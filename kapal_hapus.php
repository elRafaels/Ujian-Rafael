<?php
require __DIR__ . '/config/database.php';

$id    = (int) ($_GET['id'] ?? 0);
$pesan = '';

$stmt = mysqli_prepare($koneksi, "SELECT * FROM kapal WHERE id_kapal = ?");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$kapal = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

if (!$kapal) {
  header('Location: kapal.php');
  exit;
}

$stmtCek = mysqli_prepare($koneksi, "SELECT COUNT(*) AS total FROM jadwal WHERE id_kapal = ?");
mysqli_stmt_bind_param($stmtCek, 'i', $id);
mysqli_stmt_execute($stmtCek);
$terpakai = (int) (mysqli_fetch_assoc(mysqli_stmt_get_result($stmtCek))['total'] ?? 0);
mysqli_stmt_close($stmtCek);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if ($terpakai > 0) {
    $pesan = 'Kapal tidak boleh dihapusd karena sudah dipakai dalam jadwal keberangkatan';
  } else {
    $stmtDel = mysqli_prepare($koneksi, "DELETE FROM kapal WHERE id_kapal = ?");
    mysqli_stmt_bind_param($stmtDel, 'i', $id);
    if (mysqli_stmt_execute($stmtDel)) {
      mysqli_stmt_close($stmtDel);
      header('Location: kapal.php?status=simpan');
      exit;
    }
    $pesan = 'Gagal menghapus: ' . mysqli_error($koneksi);
    mysqli_stmt_close($stmtDel);
  }
}

$judul   = 'Hapus Kapal';
$halaman = 'kapal';
require __DIR__ . '/partials/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Hapus Kapal</h1>
  <a class="btn btn-outline-secondary" href="kapal.php">Batal</a>
</div>

<?php if ($pesan !== ''): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($pesan) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <?php if ($terpakai > 0): ?>
      <div class="alert alert-warning">
        Kapal <strong><?= htmlspecialchars($kapal['nama_kapal']) ?></strong> sudah dipakai dalam <strong><?= $terpakai ?></strong> jadwal dan tidak dapat dihapus.
      </div>
      <a class="btn btn-secondary" href="kapal.php">&laquo; Kembali ke Daftar Kapal</a>
    <?php else: ?>
      <p>Yakin ingin menghapus kapal <strong><?= htmlspecialchars($kapal['nama_kapal']) ?></strong> (<code><?= htmlspecialchars($kapal['kode_kapal']) ?></code>)?</p>
      <form method="post" class="d-flex gap-2">
        <button class="btn btn-danger" type="submit">Ya, Hapus</button>
        <a class="btn btn-outline-secondary" href="kapal.php">Batal</a>
      </form>
    <?php endif; ?>
  </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>