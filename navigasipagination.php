<?php
include 'koneksi.php';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$items_per_page = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;

$query = "SELECT COUNT(*) as total FROM tsensor";
$result = mysqli_query($koneksi, $query);
$row = mysqli_fetch_assoc($result);
$total_items = min($row['total'], 100); // Maksimal 100 data
$total_pages = ceil($total_items / $items_per_page);
$prev_page = max(1, $page - 1);
$next_page = min($total_pages, $page + 1);
?>

<nav>
    <ul class="pagination justify-content-center">
        <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
            <a class="page-link" href="#" data-page="<?= $prev_page ?>" data-limit="<?= $items_per_page ?>" aria-label="Previous">
                <span aria-hidden="true">&laquo;</span>
            </a>
        </li>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                <a class="page-link" href="#" data-page="<?= $i ?>" data-limit="<?= $items_per_page ?>"><?= $i ?></a>
            </li>
        <?php endfor; ?>

        <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : '' ?>">
            <a class="page-link" href="#" data-page="<?= $next_page ?>" data-limit="<?= $items_per_page ?>" aria-label="Next">
                <span aria-hidden="true">&raquo;</span>
            </a>
        </li>
    </ul>
</nav>
