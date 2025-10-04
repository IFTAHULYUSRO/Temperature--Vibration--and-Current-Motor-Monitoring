#include <Adafruit_SSD1306.h>
#include <Adafruit_ADS1015.h>
#include <Adafruit_GFX.h>
#include <OneWire.h>
#include <DallasTemperature.h>
#include <ESP8266HTTPClient.h>
#include <ESP8266WiFi.h>
#include <math.h>
#include "arduinoFFT.h"
#include <SimpleKalmanFilter.h>

// ===== Konfigurasi Hardware dan Parameter =====
#define ONE_WIRE_BUS D3
#define MPU6050_I2C_ADDRESS 0x68
#define SCREEN_WIDTH 128
#define SCREEN_HEIGHT 64
#define OLED_RESET -1
#define ACCEL_SENSITIVITY 16384.0
#define SAMPLING_RATE 100
#define DT (1.0 / SAMPLING_RATE)
#define NUM_SAMPLES 128
#define MA_WINDOW_SIZE 7
#define HISTORY_SIZE 6
#define RMS_INTERVAL 60000

// ===== Objek dan Variabel Global =====
OneWire oneWire(ONE_WIRE_BUS);
DallasTemperature sensors(&oneWire);
Adafruit_SSD1306 display(SCREEN_WIDTH, SCREEN_HEIGHT, &Wire, OLED_RESET);
Adafruit_ADS1115 ads;

SimpleKalmanFilter kalmanX(2, 2, 0.01);
SimpleKalmanFilter kalmanY(2, 2, 0.01);
SimpleKalmanFilter kalmanZ(2, 2, 0.01);
arduinoFFT FFT;

float velocityRMS = 0.0;
float currentRMS = 0.0;
float suhu = 0.0;
float velocityRMSHistory[HISTORY_SIZE] = {0};
float prevVelocityRMS = 0;
int historyIndex = 0;

int16_t ax_offset = 0, ay_offset = 0, az_offset = 0;
float ax_prev = 0, ay_prev = 0, az_prev = 0;
float ax_hpf = 0, ay_hpf = 0, az_hpf = 0;
double vReal[NUM_SAMPLES], vImag[NUM_SAMPLES];
uint8_t fftIndex = 0;

// WiFi
const char* ssid = "Ifta";
const char* password = "12345678";
const char* server = "192.168.0.104";

// ======== Fungsi Level dan Status Motor ========
uint8_t levelSuhu(float T)   { return (T <= 40) ? 1 : (T <= 75) ? 2 : (T <= 80) ? 3 : 4; }
uint8_t levelGet(float v)    { return (v <= 1.8) ? 1 : (v <= 2.8) ? 2 : (v <= 7.1) ? 3 : 4; }
uint8_t levelArus(float I)   { return (I <= 0.9) ? 1 : (I <= 1.3) ? 2 : (I <= 1.8) ? 3 : 4; }
String getStatusMotor(float T, float v, float I) {
  uint8_t lvl = max(levelSuhu(T), max(levelGet(v), levelArus(I)));
  switch (lvl) {
    case 1: return "BAIK";
    case 2: return "WASPADA";
    case 3: return "BAHAYA";
    default: return "KRITIS";
  }
}

// ======== Setup Awal ========
void setup() {
  Serial.begin(115200);
  Wire.begin(D2, D1);
  sensors.begin();
  ads.setGain(GAIN_TWO);
  ads.begin();

  if (!display.begin(SSD1306_SWITCHCAPVCC, 0x3C)) {
    Serial.println(F("SSD1306 failed"));
    while (1);
  }
  display.clearDisplay();

  WiFi.begin(ssid, password);
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }
  Serial.println("Berhasil Konek Ke WiFi");

  MPU6050_Init();
  calibrateAccelerometer();
}

// ======== Loop Utama ========
void loop() {
  static unsigned long lastSample = 0;
  static unsigned long lastRMSUpdate = 0;
  static unsigned long lastUpdate = 0;

  if (millis() - lastSample >= (1000 / SAMPLING_RATE)) {
    lastSample = millis();
    bacaGetaran();
  }

  if (millis() - lastRMSUpdate >= RMS_INTERVAL) {
    lastRMSUpdate = millis();
    updateRMS();
  }

  if (millis() - lastUpdate >= RMS_INTERVAL) {
    lastUpdate = millis();
    readSensors();
    displayData();
    sendDataToServer();
  }
}

// ======== Fungsi Getaran Lengkap ========
void bacaGetaran() {
  int16_t ax_raw, ay_raw, az_raw;
  readAccelerometer(ax_raw, ay_raw, az_raw);

  float ax = kalmanX.updateEstimate((ax_raw - ax_offset) * (9.81 / ACCEL_SENSITIVITY));
  float ay = kalmanY.updateEstimate((ay_raw - ay_offset) * (9.81 / ACCEL_SENSITIVITY));
  float az = kalmanZ.updateEstimate((az_raw - az_offset) * (9.81 / ACCEL_SENSITIVITY));

  const float alpha = 0.98;
  ax_hpf = alpha * (ax_hpf + ax - ax_prev);
  ay_hpf = alpha * (ay_hpf + ay - ay_prev);
  az_hpf = alpha * (az_hpf + az - az_prev);
  ax_prev = ax;
  ay_prev = ay;
  az_prev = az;

  float velocity = sqrt(sq(ax_hpf * DT) + sq(ay_hpf * DT) + sq(az_hpf * DT)) * 1000;
  float velocityFiltered = movingAverage(velocity);

  vReal[fftIndex] = velocityFiltered;
  vImag[fftIndex] = 0;
  fftIndex = (fftIndex + 1) % NUM_SAMPLES;
  if (fftIndex == 0) performFFT();
}

void updateRMS() {
  float sum = 0;
  for (int i = 0; i < NUM_SAMPLES; i++) sum += vReal[i] * vReal[i];
  float velocityRMSNow = sqrt(sum / NUM_SAMPLES);

  velocityRMSHistory[historyIndex] = velocityRMSNow;
  historyIndex = (historyIndex + 1) % HISTORY_SIZE;

  float total = 0;
  for (int i = 0; i < HISTORY_SIZE; i++) total += velocityRMSHistory[i];
  velocityRMS = total / HISTORY_SIZE;
}

// ======== Sensor Tambahan (Suhu & Arus) ========
void readSensors() {
  sensors.requestTemperatures();
  float suhu_baca = sensors.getTempCByIndex(0);
  if (suhu_baca != -127.0 && suhu_baca != 85.0) {
    suhu = suhu_baca;
  }
  currentRMS = getCorriente();
}

float getCorriente() {
  float voltage, Corriente, sum = 0;
  long waktu = millis();
  int counter = 0;

  while (millis() - waktu < 1000) {
    voltage = ads.readADC_Differential_0_1() * 0.0625F;
    Corriente = voltage * 30 / 1000.0;
    sum += sq(Corriente);
    counter++;
  }
  return sqrt(sum / counter);
}

// ======== OLED Display ========
void displayData() {
  display.clearDisplay();
  display.setTextSize(1);

  String status = getStatusMotor(suhu, velocityRMS, currentRMS);
  String title = "Motor - " + status;

  int16_t x1, y1;
  uint16_t width, height;
  display.getTextBounds(title.c_str(), 0, 0, &x1, &y1, &width, &height);
  int xPos = (SCREEN_WIDTH - width) / 2;
  int yPos = 0;

  display.setTextColor(SSD1306_WHITE);
  display.setCursor(xPos, yPos);
  display.print(title);
  display.setCursor(xPos + 1, yPos);
  display.print(title);
  display.setCursor(xPos, yPos + 1);
  display.print(title);

  char suhuStr[10], getaranStr[10], arusStr[10];
  dtostrf(suhu, 5, 2, suhuStr);
  dtostrf(velocityRMS, 5, 2, getaranStr);
  dtostrf(currentRMS, 5, 2, arusStr);

  char strSuhu[20], strGetaran[20], strArus[20];
  snprintf(strSuhu, sizeof(strSuhu), "T : %s %cC", suhuStr, 247);
  snprintf(strGetaran, sizeof(strGetaran), "V : %s mm/s", getaranStr);
  snprintf(strArus, sizeof(strArus), "I : %s A", arusStr);

  display.setCursor(0, 16); display.println(strSuhu);
  display.setCursor(0, 30); display.println(strGetaran);
  display.setCursor(0, 44); display.println(strArus);
  display.display();

  // Serial debug
  Serial.print("T: "); Serial.print(suhu, 2); Serial.println(" C");
  Serial.print("V-rms: "); Serial.print(velocityRMS, 2); Serial.println(" mm/s");
  Serial.print("I: "); Serial.print(currentRMS, 2); Serial.println(" A");
}

// ======== Fungsi MPU6050 ========
void MPU6050_Init() {
  Wire.beginTransmission(MPU6050_I2C_ADDRESS);
  Wire.write(0x6B); Wire.write(0x00); Wire.endTransmission();
  Wire.beginTransmission(MPU6050_I2C_ADDRESS);
  Wire.write(0x1C); Wire.write(0x00); Wire.endTransmission();
}

void readAccelerometer(int16_t &ax, int16_t &ay, int16_t &az) {
  Wire.beginTransmission(MPU6050_I2C_ADDRESS);
  Wire.write(0x3B);
  Wire.endTransmission(false);
  Wire.requestFrom(MPU6050_I2C_ADDRESS, 6, true);
  ax = Wire.read() << 8 | Wire.read();
  ay = Wire.read() << 8 | Wire.read();
  az = Wire.read() << 8 | Wire.read();
}

void calibrateAccelerometer() {
  int32_t sumX = 0, sumY = 0, sumZ = 0;
  for (int i = 0; i < 500; i++) {
    int16_t ax, ay, az;
    readAccelerometer(ax, ay, az);
    sumX += ax; sumY += ay; sumZ += az;
    delay(2);
  }
  ax_offset = sumX / 500;
  ay_offset = sumY / 500;
  az_offset = sumZ / 500;
}

// ======== Fungsi Tambahan ========
float movingAverage(float newValue) {
  static float buffer[MA_WINDOW_SIZE] = {0};
  static int index = 0;
  static float sum = 0;
  sum -= buffer[index];
  buffer[index] = newValue;
  sum += newValue;
  index = (index + 1) % MA_WINDOW_SIZE;
  return sum / MA_WINDOW_SIZE;
}

void performFFT() {
  FFT.Windowing(vReal, NUM_SAMPLES, FFT_WIN_TYP_HAMMING, FFT_FORWARD);
  FFT.Compute(vReal, vImag, NUM_SAMPLES, FFT_FORWARD);
  FFT.ComplexToMagnitude(vReal, vImag, NUM_SAMPLES);
}

void sendDataToServer() {
  WiFiClient client;
  const int httpPort = 80;

  if (!client.connect(server, httpPort)) {
    Serial.println("Gagal terkoneksi ke web server");
    return;
  }

  HTTPClient http;
  String link = "http://" + String(server) + "/motor/kirimdata.php?suhu=" + String(suhu, 2) +
                "&getaran=" + String(velocityRMS, 2) + "&arus=" + String(currentRMS, 2);

  http.begin(client, link);
  int httpResponseCode = http.GET();

  if (httpResponseCode > 0) {
    Serial.println("Berhasil mengirim data ke server!");
    Serial.println("Response: " + http.getString());

    // Notifikasi OLED hanya ditampilkan sekali saat pertama kali berhasil terkoneksi.
    static bool oledNotified = false;
    if (!oledNotified) {
      display.clearDisplay();
      display.setTextSize(1);
      display.setTextColor(SSD1306_WHITE);
      display.setCursor(0, 0);
      display.println("Terhubung ke Server");
      display.setCursor(0, 16);
      display.println("Data Terkirim!");
      display.display();
      delay(1000);  // Tampilkan pesan selama 1 detik
      oledNotified = true;  // Supaya tidak tampil berulang kali
    }

  } else {
    Serial.print("Gagal mengirim data. Kode error: ");
    Serial.println(httpResponseCode);
  }

  http.end();
}
