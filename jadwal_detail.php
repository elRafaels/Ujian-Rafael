<?php
require __DIR__ . '/config/database.php';

$detail = null;
if (isset($_GET['id'])) {
  $id = (int) $_GET['id'];
  $stmt = mysqli_prepare(
    $koneksi,
    "SELECT j.*, k.nama_kapal 
         FROM jadwal j 
         JOIN kapal k ON j.id_kapal = k.id_kapal 
         WHERE j.id_jadwal = ?"
  );
  mysqli_stmt_bind_param($stmt, 'i', $id);
  mysqli_stmt_execute($stmt);
  $res = mysqli_stmt_get_result($stmt);
  $detail = mysqli_fetch_assoc($res);
  mysqli_stmt_close($stmt);
}

$judul   = 'Detail Jadwal';
$halaman = 'jadwal';
require __DIR__ . '/partials/header.php';
?>

<div class="d-flex align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0">Detail Jadwal #<?= $detail ? (int) $detail['id_jadwal'] : '' ?></h1>
</div>

<?php if ($detail): ?>
  <div class="card">
    <div class="card-body">
      <table class="table mb-0">
        <tr>
          <th class="w-25">Nama Kapal</th>
          <td><?= htmlspecialchars($detail['nama_kapal']) ?></td>
        </tr>
        <tr>
          <th>Asal</th>
          <td><?= htmlspecialchars($detail['asal']) ?></td>
        </tr>
        <tr>
          <th>Tujuan</th>
          <td><?= htmlspecialchars($detail['tujuan']) ?></td>
        </tr>
        <tr>
          <th>Tanggal</th>
          <td><?= htmlspecialchars($detail['tanggal']) ?></td>
        </tr>
        <tr>
          <th>Jam Berangkat</th>
          <td><?= htmlspecialchars($detail['jam_berangkat']) ?></td>
        </tr>
        <tr>
          <th>Jam Tiba</th>
          <td><?= htmlspecialchars($detail['jam_tiba']) ?></td>
        </tr>
        <tr>
          <th>Harga</th>
          <td>Rp <?= number_format((int) $detail['harga'], 0, ',', '.') ?></td>
        </tr>
        <tr>
          <th>Status</th>
          <td><?= htmlspecialchars($detail['status']) ?></td>
        </tr>
      </table>
    </div>
  </div>
<?php else: ?>
  <div class="alert alert-warning">Data jadwal tidak ditemukan.</div>
<?php endif; ?>

<a class="btn btn-outline-secondary mt-3" href="jadwal.php">&laquo; Kembali ke daftar</a>

<?php require __DIR__ . '/partials/footer.php'; ?>