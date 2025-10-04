document.addEventListener("DOMContentLoaded", function () {
    let currentPage = 1;
    let currentLimit = 10;

    // Fungsi utama memuat data
    function loadData(page = 1, limit = 10) {
        currentPage = page;
        currentLimit = limit;

        fetch(`load_data.php?page=${page}&limit=${limit}`)
            .then(response => response.text())
            .then(html => {
                document.getElementById("tabel-body").innerHTML = html;
                loadPagination(page, limit);
            })
            .catch(error => console.error("Gagal load data:", error));
    }

    // Fungsi memuat tombol pagination
    function loadPagination(page, limit) {
        fetch(`pagination_links.php?page=${page}&limit=${limit}`)
            .then(response => response.text())
            .then(html => {
                document.getElementById("pagination-container").innerHTML = html;
                attachPaginationEvents(); // Pasang ulang listener setelah render
            })
            .catch(error => console.error("Gagal load pagination:", error));
    }

    // Pasang event listener pada tombol pagination
    function attachPaginationEvents() {
        document.querySelectorAll(".page-link").forEach(link => {
            link.addEventListener("click", function (e) {
                e.preventDefault();
                const targetPage = this.getAttribute("data-page");
                loadData(parseInt(targetPage), currentLimit);
            });
        });
    }

    // Event listener untuk dropdown limit
    document.getElementById("limit-selector").addEventListener("change", function () {
        const selectedLimit = parseInt(this.value);
        loadData(1, selectedLimit); // Reset ke halaman 1
    });

    // Load awal saat halaman dibuka
    loadData(currentPage, currentLimit);
});
