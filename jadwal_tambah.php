<?php
// ============================================================
// ujian_kompetensi/jadwal_tambah.php
// Form tambah jadwal keberangkatan kapal
// Pola acuan: contoh.php & brief.php
// ============================================================

require __DIR__ . '/config/database.php';

$pesan = '';

// Ambil daftar kapal untuk pilihan dropdown
$kapal = [];
$q = mysqli_query($koneksi, "SELECT id_kapal, nama_kapal FROM kapal ORDER BY nama_kapal ASC");
if ($q) {
    while ($row = mysqli_fetch_assoc($q)) {
        $kapal[] = $row;
    }
}

// Proses simpan data (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_kapal      = (int) ($_POST['id_kapal'] ?? 0);
    $asal          = trim($_POST['asal'] ?? '');
    $tujuan        = trim($_POST['tujuan'] ?? '');
    $tanggal       = $_POST['tanggal'] ?? '';
    $jam_berangkat = $_POST['jam_berangkat'] ?? '';
    $jam_tiba      = $_POST['jam_tiba'] ?? '';
    $harga         = (int) ($_POST['harga'] ?? 0);
    $status        = $_POST['status'] ?? 'terjadwal';

    // Validasi input
    if ($id_kapal > 0 && $asal !== '' && $tujuan !== '' && $tanggal !== '' && $jam_berangkat !== '' && $jam_tiba !== '') {
        $stmt = mysqli_prepare(
            $koneksi,
            "INSERT INTO jadwal (id_kapal, asal, tujuan, tanggal, jam_berangkat, jam_tiba, harga, status) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );
        mysqli_stmt_bind_param($stmt, 'isssssis', $id_kapal, $asal, $tujuan, $tanggal, $jam_berangkat, $jam_tiba, $harga, $status);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header('Location: jadwal.php?status=simpan');
            exit;
        } else {
            $pesan = 'Gagal menyimpan: ' . mysqli_error($koneksi);
            mysqli_stmt_close($stmt);
        }
    } else {
        $pesan = 'Kapal, asal, tujuan, tanggal, dan jam wajib diisi.';
    }
}

$judul   = 'Tambah Jadwal';
$halaman = 'jadwal';
require __DIR__ . '/partials/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Tambah Jadwal</h1>
  <a class="btn btn-outline-secondary" href="jadwal.php">Kembali</a>
</div>

<?php if ($pesan !== ''): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($pesan) ?></div>
<?php endif; ?>

<div class="card mb-4">
  <div class="card-body">
    <form method="post" class="row g-3">
      <!-- Dropdown Master Kapal -->
      <div class="col-md-6">
        <label class="form-label" for="id_kapal">Pilih Kapal</label>
        <select class="form-select" id="id_kapal" name="id_kapal" required>
          <option value="">-- pilih kapal --</option>
          <?php foreach ($kapal as $k): ?>
            <option value="<?= (int) $k['id_kapal'] ?>">
              <?= htmlspecialchars($k['nama_kapal']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Status -->
      <div class="col-md-6">
        <label class="form-label" for="status">Status</label>
        <select class="form-select" id="status" name="status">
          <option value="terjadwal">terjadwal</option>
          <option value="berangkat">berangkat</option>
          <option value="selesai">selesai</option>
          <option value="batal">batal</option>
        </select>
      </div>

      <!-- Asal -->
      <div class="col-md-6">
        <label class="form-label" for="asal">Asal</label>
        <input class="form-control" id="asal" type="text" name="asal" placeholder="Pelabuhan asal" required>
      </div>

      <!-- Tujuan -->
      <div class="col-md-6">
        <label class="form-label" for="tujuan">Tujuan</label>
        <input class="form-control" id="tujuan" type="text" name="tujuan" placeholder="Pelabuhan tujuan" required>
      </div>

      <!-- Tanggal -->
      <div class="col-md-4">
        <label class="form-label" for="tanggal">Tanggal</label>
        <input class="form-control" id="tanggal" type="date" name="tanggal" required>
      </div>

      <!-- Jam Berangkat -->
      <div class="col-md-4">
        <label class="form-label" for="jam_berangkat">Jam Berangkat</label>
        <input class="form-control" id="jam_berangkat" type="time" name="jam_berangkat" required>
      </div>

      <!-- Jam Tiba -->
      <div class="col-md-4">
        <label class="form-label" for="jam_tiba">Jam Tiba</label>
        <input class="form-control" id="jam_tiba" type="time" name="jam_tiba" required>
      </div>

      <!-- Harga -->
      <div class="col-md-6">
        <label class="form-label" for="harga">Harga</label>
        <input class="form-control" id="harga" type="number" name="harga" min="0" placeholder="0" required>
      </div>

      <div class="col-12 mt-3">
        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-secondary" href="jadwal.php">Batal</a>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
