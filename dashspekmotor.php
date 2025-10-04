<?php
include 'koneksi.php';
date_default_timezone_set('Asia/Jakarta');

$query = "SELECT * FROM tmotor ORDER BY id_mtr DESC LIMIT 1";
$result = mysqli_query($koneksi, $query);

if (!$result) {
  die("Query gagal: " . mysqli_error($koneksi));
}

$data = mysqli_fetch_assoc($result);
?>

<div class="row">
  <!-- Container Utama -->
  <div style="padding: 10px;">
    <div style="padding: 3px; border: 1px solid #ddd; border-radius: 1px;">
      <!-- Header -->
      <div
        style="background-color: #007bff; color: white; padding: 3px; text-align: center; font-size: 20px; font-weight: bold;">
        Data Spesifikasi Motor
      </div>

      <!-- Konten -->
      <div style="display: flex; padding: 13px;">
        <!-- Kolom Kiri: Spesifikasi -->
        <div style="flex: 2.4; padding-left: 30px;">
          <table style="width: 100%; border-collapse: collapse; font-size: 18px;">
            <tr>
              <td style="font-weight: bold; padding: 2px 6px;">Tanggal Upload</td>
              <td style="padding: 2px 6px;">:
                <?= isset($data['tgl_upload']) ? date('H:i d-m-Y', strtotime($data['tgl_upload'])) : 'Data tidak tersedia'; ?>
              </td>
            </tr>
            <tr>
              <td style="font-weight: bold; padding: 2px 6px;">No. Seri</td>
              <td style="padding: 2px 6px;">:
                <?= isset($data['no_seri']) ? htmlspecialchars($data['no_seri']) : 'Data tidak tersedia'; ?>
              </td>
            </tr>
            <tr>
              <td style="font-weight: bold; padding: 2px 6px;">Tahun Produksi</td>
              <td style="padding: 2px 6px;">:
                <?= isset($data['tahun_produksi']) ? htmlspecialchars($data['tahun_produksi']) : 'Data tidak tersedia'; ?>
              </td>
            </tr>
            <tr>
              <td style="font-weight: bold; padding: 2px 6px;">Tipe Motor</td>
              <td style="padding: 2px 6px;">:
                <?= isset($data['tipe_motor']) ? htmlspecialchars($data['tipe_motor']) : 'Data tidak tersedia'; ?>
              </td>
            </tr>
            <tr>
              <td style="font-weight: bold; padding: 2px 6px;">RPM</td>
              <td style="padding: 2px 6px;">:
                <?= isset($data['rpm']) ? htmlspecialchars($data['rpm']) : 'Data tidak tersedia'; ?>
              </td>
            </tr>
            <tr>
              <td style="font-weight: bold; padding: 2px 6px;">Kapasitas Daya</td>
              <td style="padding: 2px 6px;">:
                <?= isset($data['kapasitas_daya']) ? htmlspecialchars($data['kapasitas_daya']) : 'Data tidak tersedia'; ?>
                HP
              </td>
            </tr>
            <tr>
              <td style="font-weight: bold; padding: 2px 6px;">Suhu Maksimum</td>
              <td style="padding: 2px 6px;">:
                <?= isset($data['suhu_maksimum']) ? htmlspecialchars($data['suhu_maksimum']) : 'Data tidak tersedia'; ?>
                °C
              </td>
            </tr>
            <tr>
              <td style="font-weight: bold; padding: 2px 6px;">Getaran Maksimum</td>
              <td style="padding: 2px 6px;">:
                <?= isset($data['getaran_maksimum']) ? htmlspecialchars($data['getaran_maksimum']) : 'Data tidak tersedia'; ?>
                mm/s
              </td>
            </tr>
            <tr>
              <td style="font-weight: bold; padding: 2px 6px;">Arus Maksimum</td>
              <td style="padding: 2px 6px;">:
                <?= isset($data['arus_maksimum']) ? htmlspecialchars($data['arus_maksimum']) : 'Data tidak tersedia'; ?>
                Ampere
              </td>
            </tr>
            <tr>
              <td style="font-weight: bold; padding: 2px 6px;">Perusahaan</td>
              <td style="padding: 2px 6px;">:
                <?= isset($data['perusahaan']) ? htmlspecialchars($data['perusahaan']) : 'Data tidak tersedia'; ?>
              </td>
            </tr>
          </table>
        </div>

        <!-- Kolom Kanan: Gambar -->
        <div style="flex: 1.5; text-align: center; padding-left: 30px;">
          <div style="border: 1px solid #ddd; padding: 10px; border-radius: 5px;">
            <!-- Gambar motor -->
            <img src="<?= htmlspecialchars($data['gambar']) ?>" id="gambarZoom" alt="Gambar Motor"
              style="max-width: 100%; max-height: 320px; border-radius: 10px; cursor: zoom-in;"
              onclick="openModal(this.src)">

            <!-- Modal untuk zoom -->
            <div id="myModal" class="modal">
              <div class="modal-content-wrapper">
                <div style="position: relative;">
                  <span class="close" onclick="closeModal()">&times;</span>
                  <img class="modal-content zoom-draggable" id="img01" src="">
                </div>
              </div>
            </div>

            <!-- Info Tipe Motor -->
            <div
              style="margin-top: 1px; background-color: #007bff; color: white; padding: 2px; border-radius: 1px; word-wrap: break-word; overflow-wrap: break-word; white-space: normal; font-size: clamp(7px, 1.5vw, 18px);">
              <strong>Tipe Motor:</strong>
              <?= isset($data['tipe_motor']) ? htmlspecialchars($data['tipe_motor']) : 'Gambar Motor'; ?>
            </div>
          </div>
        </div>

        <!-- STYLE untuk modal -->
        <style>
          .modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.8);
            align-items: center;
            justify-content: center;
          }

          .modal-content-wrapper {
            position: relative;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            max-width: 100vw;
            max-height: 100vh;
            padding-top: 0;
          }

          .modal-content {
            display: block;
            width: auto;
            height: auto;
            border-radius: 10px;
            object-fit: contain;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.5);
            /* Faster zoom animation */
            transition: transform 0.05s cubic-bezier(.4, 2, .6, 1);
            max-width: 90vw;
            max-height: 90vh;
            margin: 0 auto;
          }

          .zoom-draggable {
            cursor: zoom-in;
            user-select: none;
          }

          .zoom-draggable:active {
            cursor: zoom-in;
          }

          .close {
            position: absolute;
            top: 10px;
            right: 20px;
            color: white;
            font-size: 30px;
            font-weight: bold;
            cursor: pointer;
          }

          .close:hover {
            background-color: rgba(255, 255, 255, 0.9);
            color: black;
          }
        </style>
        <!-- JavaScript for modal zoom is now in zoom.js -->

        <script src="js/zoom.js"></script>
      </div>
    </div>
  </div>
</div>
