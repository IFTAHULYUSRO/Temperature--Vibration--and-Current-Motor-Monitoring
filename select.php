<?php
// select.php
$selected_limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
?>

<form id="limitForm" class="d-flex align-items-center">
    <span class="me-2">Tampilkan:</span>
    <select class="form-select me-2" id="limitSelector" name="limit" style="width: auto;">
        <option value="10" <?= ($selected_limit == 10) ? 'selected' : '' ?>>10</option>
        <option value="25" <?= ($selected_limit == 25) ? 'selected' : '' ?>>25</option>
        <option value="50" <?= ($selected_limit == 50) ? 'selected' : '' ?>>50</option>
    </select>
    <span>Entri</span>
</form>
