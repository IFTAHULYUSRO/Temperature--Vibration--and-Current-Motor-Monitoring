let currentPage = 1;
let currentLimit = 10;

function loadDropdownLimit() {
    $("#dropdown-container").load("select.php", function () {
        $("#limitSelector").val(currentLimit); // Set default
        $("#limitSelector").on("change", function () {
            currentLimit = parseInt($(this).val());
            currentPage = 1; // reset ke halaman pertama
            loadTableData();
            loadPagination();
        });
    });
}

function loadTableData(page = currentPage, limit = currentLimit) {
    currentPage = page;
    currentLimit = limit;
    $("#tbodysensor").load("tbody.php?page=" + page + "&limit=" + limit);
}

function loadPagination(page = currentPage, limit = currentLimit) {
    $("#pagination-container").load("navigasipagination.php?page=" + page + "&limit=" + limit);
}

$(document).ready(function () {
    loadDropdownLimit();
    loadTableData();
    loadPagination(currentPage, currentLimit);

    $(document).on('click', '.pagination a.page-link', function (e) {
        e.preventDefault();
        const selectedPage = $(this).data('page');
        const limit = $(this).data('limit') || currentLimit;

        currentPage = selectedPage;
        currentLimit = parseInt(limit);

        loadPagination(currentPage, currentLimit);
        loadTableData(currentPage, currentLimit);
    });

    setInterval(() => loadTableData(currentPage, currentLimit), 20000);
});
