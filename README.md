# Sistem Monitoring Suhu, Getaran, dan Arus Motor Induksi

Proyek ini merupakan sistem **monitoring kondisi motor induksi berbasis IoT** yang dikembangkan menggunakan **NodeMCU ESP8266** sebagai mikrokontroler dan **template web SB Admin 2** sebagai dasar tampilan antarmuka. Sistem memungkinkan pemantauan **suhu, getaran, dan arus motor** secara *real-time* melalui web server.

---

## 📘 Deskripsi Umum

Aplikasi menampilkan data sensor yang dikirim dari NodeMCU ESP8266 ke database web server menggunakan protokol HTTP. Nilai hasil pembacaan sensor divisualisasikan dalam bentuk **indikator status motor, spesifikasi motor, grafik, dan  tabel **, sebagaimana tampak pada gambar berikut:

![Dashboard Monitoring Motor IoT](img/Dashboard.png)

---

## 🧩 Komponen Utama

| Komponen | Fungsi |
|-----------|---------|
| NodeMCU ESP8266 | Mikrokontroler dan modul Wi-Fi untuk akuisisi dan pengiriman data |
| DS18B20 | Sensor suhu digital (°C) |
| MPU6050 | Sensor getaran berbasis akselerometer-gyroscope (mm/s) |
| SCT-013-30A + ADS1115 | Sensor arus dan ADC 16-bit untuk pembacaan arus (A) |
| OLED Display | Tampilan lokal nilai sensor |
| Web server (PHP + MySQL) | Penyimpanan data dan visualisasi di dashboard |

---

## 💡 Fitur Utama

1. **Monitoring Real-Time**  
   Menampilkan data suhu, getaran, dan arus motor secara langsung di dashboard.

2. **Penentuan Status Motor**  
   Sistem menentukan status *Aman*, *Waspada*, atau *Bahaya* berdasarkan ambang batas parameter.

3. **Data Spesifikasi Motor**  
   Menyimpan identitas motor: tipe, RPM, daya, dan informasi pabrikan.

4. **Visualisasi Data Sensor**  
   - Grafik linier (Chart.js)  
   - Tabel histori data dengan pagination dan sorting (DataTables)

5. **Integrasi Database MySQL**  
   Data dari ESP8266 dikirim lewat HTTP POST ke skrip PHP dan disimpan ke tabel database.

---
## ⚙️ Struktur Folder
---
/monitoring-motor-iot
│
├── /img/ # Gambar, termasuk Dashboard.png
├── ambildata.php # File koneksi & konfigurasi database
├── /pages/ # Halaman dashboard, input data, run, laporan
├── index.php # Halaman utama dashboard
├── kirimdata.php # Endpoint untuk menerima data sensor (HTTP POST)
└── README.md # Dokumentasi proyek

## 🔄 Alur Data dari ESP8266 ke Dashboard

1. **Pembacaan Sensor**  
   NodeMCU ESP8266 membaca:
   - Suhu dari DS18B20 melalui protokol 1-Wire  
   - Getaran dari MPU6050 melalui I²C  
   - Arus dari SCT-013-30A + ADS1115 melalui I²C  

2. **Pemrosesan Data**  
   Nilai mentah difilter menggunakan **Kalman Filter** dan **High-Pass Filter**, lalu dihitung menjadi *Velocity RMS* untuk parameter getaran.

3. **Pengiriman Data**  
   ESP8266 membentuk paket HTTP POST berisi data sensor (suhu, getaran, arus, status motor) dan mengirimkannya ke file `insert.php` di server melalui koneksi Wi-Fi.

4. **Penyimpanan Data**  
   File `kirimdata.php` memproses data dan menyimpannya ke database MySQL (tabel `tsensor` dan tabel `tmotor`).

5. **Visualisasi Data**  
   - File `index.php` mengambil data terbaru dari database.  
   - Nilai ditampilkan pada:
     - **Panel Status Motor**
     - **Grafik Sensor** (Chart.js)
     - **Tabel Database Sensor** (DataTables)
   - Status motor diperbarui otomatis sesuai ambang batas.

---

## 🖥️ Antarmuka Dashboard

Dashboard memiliki empat bagian utama:

1. **Panel Status Motor** – menampilkan nilai suhu, getaran, arus, serta status kondisi (*Aman/Waspada/Bahaya*).  
2. **Data Spesifikasi Motor** – menampilkan informasi nameplate dan foto motor.  
3. **Grafik Sensor** – grafik linier perubahan nilai suhu, getaran, dan arus terhadap waktu.  
4. **Tabel Database Sensor** – menampilkan histori data lengkap dengan tanggal dan waktu pembacaan.

---

## 🧾 Lisensi

Proyek ini dikembangkan untuk keperluan akademik berdasarkan template **[SB Admin 2](https://startbootstrap.com/theme/sb-admin-2)** dari Start Bootstrap dan dirilis di bawah lisensi **MIT**.
