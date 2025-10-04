function aturWarnaStatusSMotor(el, status) {
  const s = status ? status.trim().toLowerCase() : "";
  el.style.backgroundColor = '';
  el.style.color = '';

  if (["baik"].includes(s)) {
    el.style.color = "#2ecc71"; // hijau stabil
  } else if (["waspada"].includes(s)) {
    el.style.color = "#f1c40f"; // kuning cerah
  } else if (["bahaya"].includes(s)) {
    el.style.color = "#e74c3c"; // merah tegas
  } else if (["kritis"].includes(s)) {
    el.style.color = "#e67e22"; // oranye gelap
  } else {
    el.style.color = "gray";
  }
}

function aturWarnaStatusSuhu(el, status) {
  const s = status ? status.trim().toLowerCase() : "";
  el.style.backgroundColor = '';
  el.style.color = '';

  if (["aman"].includes(s)) {
    el.style.color = "#2ecc71"; // hijau stabil
  } else if (["awas"].includes(s)) {
    el.style.color = "#f1c40f"; // kuning cerah
  } else if (["panas"].includes(s)) {
    el.style.color = "#e67e22"; // oranye gelap
  } else if (["overheat"].includes(s)) {
    el.style.color = "#e74c3c"; // merah tegas
  } else {
    el.style.color = "gray";
  }
}

function aturWarnaStatusGetaran(el, status) {
  const s = status ? status.trim().toLowerCase() : "";
  el.style.backgroundColor = '';
  el.style.color = '';

  if (["aman"].includes(s)) {
    el.style.color = "#2ecc71"; // hijau stabil
  } else if (["awas"].includes(s)) {
    el.style.color = "#3498db"; // biru tenang
  } else if (["bahaya"].includes(s)) {
    el.style.color = "#e74c3c"; // merah tegas
  } else if (["kritis"].includes(s)) {
    el.style.color = "#e67e22"; // oranye gelap
  } else {
    el.style.color = "gray";
  }
}

function aturWarnaStatusArus(el, status) {
  const s = status ? status.trim().toLowerCase() : "";
  el.style.backgroundColor = '';
  el.style.color = '';

  if (["aman"].includes(s)) {
    el.style.color = "#2ecc71"; // hijau stabil
  } else if (["awas"].includes(s)) {
    el.style.color = "#f1c40f"; // kuning cerah
  } else if (["tinggi"].includes(s)) {
    el.style.color = "#e74c3c"; // merah tegas
  } else if (["kritis"].includes(s)) {
    el.style.color = "#e67e22"; // oranye gelap
  } else {
    el.style.color = "gray";
  }
}

// Fungsi untuk Memuat Data Semua Sensor
// Fungsi untuk memuat data suhu
async function muatSuhu() {
  try {
    const res = await fetch('fungsisuhu.php');
    const data = await res.json(); // { suhu: 32, status: "Aman" }

    document.getElementById('suhuVal').textContent = data.suhu + ' °C';

    const el = document.getElementById('suhuStatus');
    el.textContent = data.status;
    aturWarnaStatusSuhu(el, data.status);
  } catch (error) {
    console.error("Gagal memuat data suhu:", error);
    document.getElementById('suhuVal').textContent = 'Error';

    const el = document.getElementById('suhuStatus');
    el.textContent = 'Tidak tersedia';
    el.style.color = "gray";
  }
}

// Fungsi untuk memuat data getaran
async function muatGetaran() {
  try {
    const res = await fetch('fungsigetaran.php');
    const data = await res.json(); // { getaran: 1.7, status: "Aman" }

    document.getElementById('getaranVal').textContent = data.getaran + ' mm/s';

    const el = document.getElementById('getaranStatus');
    el.textContent = data.status;
    aturWarnaStatusGetaran(el, data.status);
  } catch (error) {
    console.error("Gagal memuat data getaran:", error);
    document.getElementById('getaranVal').textContent = 'Error';

    const el = document.getElementById('getaranStatus');
    el.textContent = 'Tidak tersedia';
    el.style.color = "gray";
  }
}

// Fungsi untuk memuat data arus
async function muatArus() {
  try {
    const res = await fetch('fungsiarus.php');
    const data = await res.json(); // { arus: 2.3, status: "Aman" }

    document.getElementById('arusVal').textContent = data.arus + ' A';

    const el = document.getElementById('arusStatus');
    el.textContent = data.status;
    console.log("Status arus dari backend:", data.status, "Setelah trim & lower:", data.status.trim().toLowerCase()); // Debug: cek status yang diterima
    aturWarnaStatusArus(el, data.status);
  } catch (error) {
    console.error("Gagal memuat data arus:", error);
    document.getElementById('arusVal').textContent = 'Error';

    const el = document.getElementById('arusStatus');
    el.textContent = 'Tidak tersedia';
    el.style.color = "gray";
  }
}

// Fungsi untuk memuat status keseluruhan motor dan ubah warna teks
async function muatStatusMotor() {
  try {
    const res = await fetch('fungsimotor.php');
    const data = await res.json(); // { status: "Baik" }

    const el = document.getElementById('statusMotor');
    if (el) {
      el.textContent = data.status;
      aturWarnaStatusSMotor(el, data.status);
    } else {
      console.error("Elemen dengan id 'statusMotor' tidak ditemukan di DOM.");
    }
  } catch (error) {
    console.error("Gagal memuat status motor:", error);
    const el = document.getElementById('statusMotor');
    if (el) {
      el.textContent = "Error";
      el.style.color = "gray";
    }
  }
}

// Jalankan semua fungsi saat halaman dimuat
muatSuhu();
muatGetaran();
muatArus();
muatStatusMotor();

// Perbarui otomatis setiap 30 detik
setInterval(muatSuhu, 20000);
setInterval(muatGetaran, 20000);
setInterval(muatArus, 20000);
setInterval(muatStatusMotor, 20000);
