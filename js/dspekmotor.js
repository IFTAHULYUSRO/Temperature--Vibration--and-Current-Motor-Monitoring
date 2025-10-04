document.addEventListener("DOMContentLoaded", function () {
  fetch("dashspekmotor.php")
    .then(response => {
      if (!response.ok) {
        throw new Error("Gagal memuat data");
      }
      return response.text();
    })
    .then(html => {
      document.getElementById("spekmotor-container").innerHTML = html;
    })
    .catch(error => {
      console.error("Terjadi kesalahan:", error);
      document.getElementById("spekmotor-container").innerHTML = "<p>Gagal memuat data spesifikasi motor.</p>";
    });
});
