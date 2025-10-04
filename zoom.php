<?php
// Ambil URL gambar dari parameter GET
$gambar = isset($_GET['src']) ? $_GET['src'] : null;

// Validasi keamanan agar tidak kosong atau script
if (!$gambar || !filter_var($gambar, FILTER_VALIDATE_URL)) {
    echo "URL gambar tidak valid.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <script src="https://cdn.jsdelivr.net/npm/@panzoom/panzoom@9.4.0/dist/panzoom.min.js"></script>
  <meta charset="UTF-8">
  <title>Zoom Gambar</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    body {
      margin: 0;
      background-color: #000;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      overflow: auto;
    }
    img {
      max-width: 100%;
      height: auto;
      cursor: zoom-in;
    }
  </style>
</head>
<body>
  <img src="<?= htmlspecialchars($gambar) ?>" alt="Gambar Zoom">
  <script>
  const image = document.querySelector('img');
  const panzoom = Panzoom(image, {
    maxScale: 5,
    contain: 'outside',
    cursor: 'grab'
  });

  // Enable mouse wheel zoom
  image.parentElement.addEventListener('wheel', panzoom.zoomWithWheel);
</script>

</body>
</html>
