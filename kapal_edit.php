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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $kode      = trim($_POST['kode_kapal'] ?? '');
  $nama      = trim($_POST['nama_kapal'] ?? '');
  $jenis     = $_POST['jenis'] ?? '';
  $kapasitas = (int) ($_POST['kapasitas'] ?? 0);
  $status    = $_POST['status'] ?? 'aktif';

  if ($kode !== '' && $nama !== '' && $jenis !== '') {
    $stmt = mysqli_prepare($koneksi, "UPDATE kapal SET kode_kapal = ?, nama_kapal = ?, jenis = ?, kapasitas = ?, status = ? WHERE id_kapal = ?");
    mysqli_stmt_bind_param($stmt, 'sssisi', $kode, $nama, $jenis, $kapasitas, $status, $id);
    if (mysqli_stmt_execute($stmt)) {
      mysqli_stmt_close($stmt);
      header('Location: kapal.php?status=simpan');
      exit;
    }
    $pesan = 'Gagal menyimpan: ' . mysqli_error($koneksi);
    mysqli_stmt_close($stmt);
  } else {
    $pesan = 'Lengkapi semua field yang wajib diisi.';
  }
}

$judul   = 'Edit Kapal';
$halaman = 'kapal';
require __DIR__ . '/partials/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Edit Kapal</h1>
  <a class="btn btn-outline-secondary" href="kapal.php">Batal</a>
</div>

<?php if ($pesan !== ''): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($pesan) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <form method="post" class="row g-3">
      <div class="col-md-3">
        <label class="form-label" for="kode_kapal">Kode Kapal</label>
        <input class="form-control" id="kode_kapal" type="text" name="kode_kapal" value="<?= htmlspecialchars($_POST['kode_kapal'] ?? $kapal['kode_kapal']) ?>" required>
      </div>
      <div class="col-md-5">
        <label class="form-label" for="nama_kapal">Nama Kapal</label>
        <input class="form-control" id="nama_kapal" type="text" name="nama_kapal" value="<?= htmlspecialchars($_POST['nama_kapal'] ?? $kapal['nama_kapal']) ?>" required>
      </div>
      <div class="col-md-4">
        <label class="form-label" for="jenis">Jenis</label>
        <?php $jns = $_POST['jenis'] ?? $kapal['jenis']; ?>
        <select class="form-select" id="jenis" name="jenis" required>
          <option value="Ferry" <?= $jns === 'Ferry' ? 'selected' : '' ?>>Ferry</option>
          <option value="Kargo" <?= $jns === 'Kargo' ? 'selected' : '' ?>>Kargo</option>
          <option value="Speedboat" <?= $jns === 'Speedboat' ? 'selected' : '' ?>>Speedboat</option>
        </select>
      </div>
      <div class="col-md-4">
        <label class="form-label" for="kapasitas">Kapasitas</label>
        <input class="form-control" id="kapasitas" type="number" name="kapasitas" min="0" value="<?= (int) ($_POST['kapasitas'] ?? $kapal['kapasitas']) ?>" required>
      </div>
      <div class="col-md-8">
        <label class="form-label d-block">Status</label>
        <?php $st = $_POST['status'] ?? $kapal['status']; ?>
        <?php foreach (['aktif' => 'Aktif', 'perbaikan' => 'Perbaikan', 'nonaktif' => 'Nonaktif'] as $val => $lbl): ?>
          <div class="form-check form-check-inline">
            <input class="form-check-input" type="radio" name="status" id="st_<?= $val ?>" value="<?= $val ?>" <?= $st === $val ? 'checked' : '' ?>>
            <label class="form-check-label" for="st_<?= $val ?>"><?= $lbl ?></label>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="col-12 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
        <a class="btn btn-outline-secondary" href="kapal.php">Batal</a>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>