<?php
require __DIR__ . '/config/database.php';

$bulanIni = (int) date('n');
$tahunIni = (int) date('Y');

$namaBulan = [
  1 => 'Januari',
  2 => 'Februari',
  3 => 'Maret',
  4 => 'April',
  5 => 'Mei',
  6 => 'Juni',
  7 => 'Juli',
  8 => 'Agustus',
  9 => 'September',
  10 => 'Oktober',
  11 => 'November',
  12 => 'Desember'
];
$namaBulanIni = $namaBulan[$bulanIni] ?? '';

$qKapal = mysqli_query(
  $koneksi,
  "SELECT COUNT(*) AS total FROM kapal WHERE status = 'aktif'"
);
$kapalAktif = ($qKapal && $row = mysqli_fetch_assoc($qKapal)) ? (int) $row['total'] : 0;

$qJadwal = mysqli_query(
  $koneksi,
  "SELECT COUNT(*) AS total 
     FROM jadwal 
     WHERE MONTH(tanggal) = $bulanIni AND YEAR(tanggal) = $tahunIni"
);
$jadwalBulanIni = ($qJadwal && $row = mysqli_fetch_assoc($qJadwal)) ? (int) $row['total'] : 0;

$judul   = 'Dashboard';
$halaman = 'dashboard';
require __DIR__ . '/partials/header.php';
?>

<div class="page-hero p-4 p-md-5 mb-4 shadow-sm">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
      <h1 class="h2 fw-bold mb-2">Selamat Datang di Pelabuhan Kokoa</h1>
      <p class="lead mb-0">Sistem Informasi Penjadwalan Keberangkatan Kapal</p>
    </div>
    <span class="badge bg-light text-dark fs-6 px-3 py-2">Periode: <?= $namaBulanIni ?> <?= $tahunIni ?></span>
  </div>
</div>

<div class="row g-4 mb-4">
  <div class="col-md-6">
    <div class="card text-bg-primary h-100 shadow-sm border-0">
      <div class="card-body d-flex flex-column justify-content-between p-4">
        <div>
          <div class="text-uppercase small opacity-75 fw-semibold">Kapal Aktif</div>
          <div class="display-5 fw-bold my-2"><?= $kapalAktif ?></div>
          <p class="small opacity-75 mb-3">Total armada kapal berstatus aktif yang siap beroperasi.</p>
        </div>
        <div>
          <a href="kapal.php" class="btn btn-light btn-sm fw-semibold text-primary">Lihat Data Kapal &rarr;</a>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card text-bg-warning h-100 shadow-sm border-0">
      <div class="card-body d-flex flex-column justify-content-between p-4">
        <div>
          <div class="text-uppercase small opacity-75 fw-semibold text-dark">Jadwal Bulan Ini (<?= $namaBulanIni ?>)</div>
          <div class="display-5 fw-bold my-2 text-dark"><?= $jadwalBulanIni ?></div>
          <p class="small opacity-75 text-dark mb-3">Total keberangkatan kapal pada bulan <?= $namaBulanIni ?> <?= $tahunIni ?>.</p>
        </div>
        <div>
          <a href="laporan_jadwal.php?bulan=<?= $bulanIni ?>&tahun=<?= $tahunIni ?>" class="btn btn-dark btn-sm fw-semibold">Lihat Laporan Bulan Ini &rarr;</a>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="card shadow-sm">
  <div class="card-body p-4">
    <h2 class="h5 fw-bold mb-3">Akses Cepat</h2>
    <div class="d-flex flex-wrap gap-2">
      <a href="jadwal.php" class="btn btn-outline-primary">Daftar Jadwal</a>
      <a href="jadwal_tambah.php" class="btn btn-primary">+ Tambah Jadwal</a>
      <a href="kapal.php" class="btn btn-outline-secondary">Daftar Kapal</a>
      <a href="laporan_jadwal.php" class="btn btn-outline-success">Laporan Jadwal</a>
    </div>
  </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>