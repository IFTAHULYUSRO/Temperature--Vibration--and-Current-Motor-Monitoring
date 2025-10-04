// Variabel global untuk menyimpan instance grafik
let chartInstance = null;

// Fungsi untuk mengambil data dan memperbarui grafik
function fetchDataAndUpdateChart() {
    // Ambil nilai filter dan rentang waktu
    const dataOption = document.getElementById('dataOption').value;
    const startDate = document.getElementById('startDate').value;
    const endDate = document.getElementById('endDate').value;

    // Fetch data dengan AJAX
    fetch(`kirimdatagrafikrun.php?dataOption=${dataOption}&startDate=${startDate}&endDate=${endDate}`)
        .then(response => response.json())
        .then(data => {
            console.log(data); // Debugging
            const tanggal = data.tanggal;
            const suhu = data.suhu.map(Number);      // Konversi ke angka
            const getaran = data.getaran.map(Number);
            const arus = data.arus.map(Number);

            // Update grafik
            updateChart(tanggal, suhu, getaran, arus, dataOption);
        })
        .catch(error => {
            console.error("Error fetching data:", error);
            alert("Gagal mengambil data. Periksa koneksi atau format tanggal!");
        });
}

// Fungsi untuk memperbarui grafik
function updateChart(tanggal, suhu, getaran, arus, option) {
    // Data grafik
    const chartData = {
        labels: tanggal,
        datasets: []
    };

    // Tambahkan dataset sesuai pilihan
    if (option === 'suhu' || option === 'all') {
        chartData.datasets.push({
            label: 'Suhu',
            data: suhu,
            backgroundColor: 'rgba(255, 99, 132, 0.2)',
            borderColor: 'rgb(235, 84, 117)',
            borderWidth: 1
        });
    }
    if (option === 'getaran' || option === 'all') {
        chartData.datasets.push({
            label: 'Getaran',
            data: getaran,
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: 'rgb(32, 25, 230)',
            borderWidth: 1
        });
    }
    if (option === 'arus' || option === 'all') {
        chartData.datasets.push({
            label: 'Arus',
            data: arus,
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            borderColor: 'rgb(9, 160, 62)',
            borderWidth: 1
        });
    }

    // Hapus grafik sebelumnya jika ada
    if (chartInstance !== null) {
        chartInstance.destroy();
    }

    // Buat grafik baru
    const ctx = document.getElementById('sensorChart').getContext('2d');
    chartInstance = new Chart(ctx, {
        type: 'line',
        data: chartData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: 0 // Non-animasi agar tidak bergetar
            },
            plugins: {
                legend: { position: 'top' },
                tooltip: { mode: 'index', intersect: false }
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: (() => {
                            const start = new Date(tanggal[0]);
                            const end = new Date(tanggal[tanggal.length - 1]);

                            const format = (date) => date.toLocaleDateString('id-ID', {
                                day: '2-digit',
                                month: 'long',
                                year: 'numeric'
                            });

                            return (start.toDateString() === end.toDateString())
                                ? format(start)
                                : `${format(start)} - ${format(end)}`;
                        })()
                    },
                    ticks: {
                        autoSkip: true,
                        maxTicksLimit: 10,
                        callback: function (value) {
                            const label = this.getLabelForValue(value);
                            const date = new Date(label);
                            if (isNaN(date)) return label;
                            const hours = date.getHours().toString().padStart(2, '0');
                            const minutes = date.getMinutes().toString().padStart(2, '0');
                            return `${hours}:${minutes}`;
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    title: { display: true, text: 'Nilai Sensor' }
                }
            },
        }
    }
    );
}

// Event Listener untuk tombol RUN
document.getElementById('formRunButton').addEventListener('submit', function (e) {
    e.preventDefault(); // Mencegah form reload
    fetchDataAndUpdateChart(); // Panggil fungsi untuk mengambil data dan memperbarui grafik
});


// Panggil data awal saat halaman dimuat
fetchDataAndUpdateChart();