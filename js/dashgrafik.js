let chart;

function buatGrafik(data) {
    const ctx = document.getElementById('sensorChart').getContext('2d');

    if (chart) {
        chart.destroy(); // agar tidak double chart
    }

    chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.waktu,
            datasets: [
                {
                    label: 'Suhu',
                    data: data.suhu,
                    borderColor: 'red',
                    fill: false
                },
                {
                    label: 'Getaran',
                    data: data.getaran,
                    borderColor: 'blue',
                    fill: false
                },
                {
                    label: 'Arus',
                    data: data.arus,
                    borderColor: 'green',
                    fill: false
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false, // PENTING agar bisa pakai tinggi fleksibel
            scales: {
                x: {
                    title: {
                        display: true,
                        text: (() => {
                            const start = new Date(data.waktu[0]);
                            const end = new Date(data.waktu[data.waktu.length - 1]);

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
    });
}

function muatData() {
    fetch('ambildata.php')
        .then(response => response.json())
        .then(data => {
            buatGrafik(data);
        })
        .catch(error => console.error('Gagal mengambil data:', error));
}

// Jalankan saat halaman dimuat
document.addEventListener('DOMContentLoaded', function () {
    muatData();
    setInterval(muatData, 20000); // Refresh tiap 5 detik
});
