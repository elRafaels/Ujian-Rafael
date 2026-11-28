<?php
require __DIR__ . '/config/database.php';

$bulan = (int) ($_GET['bulan'] ?? 0);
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

if ($bulan >= 1 && $bulan <= 12) {
  $stmt = mysqli_prepare($koneksi, "SELECT j.*, k.nama_kapal FROM jadwal j JOIN kapal k ON j.id_kapal = k.id_kapal WHERE MONTH(j.tanggal) = ? ORDER BY j.tanggal DESC, j.jam_berangkat DESC");
  mysqli_stmt_bind_param($stmt, 'i', $bulan);
  mysqli_stmt_execute($stmt);
  $hasil = mysqli_stmt_get_result($stmt);
} else {
  $hasil = mysqli_query($koneksi, "SELECT j.*, k.nama_kapal FROM jadwal j JOIN kapal k ON j.id_kapal = k.id_kapal ORDER BY j.tanggal DESC, j.jam_berangkat DESC");
}

$daftar = [];
$total  = 0;
if ($hasil) {
  while ($b = mysqli_fetch_assoc($hasil)) {
    $daftar[] = $b;
    $total   += (float) $b['harga'];
  }
}

$judul   = 'Laporan Jadwal';
$halaman = 'laporan';
require __DIR__ . '/partials/header.php';
?>

<div class="d-print-none d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h3 mb-0">Laporan Jadwal Kapal</h1>
    <small class="text-secondary">Rekapitulasi jadwal keberangkatan &amp; total pendapatan</small>
  </div>
  <button class="btn btn-outline-primary" onclick="window.print()">Cetak</button>
</div>

<!-- flter bulan -->
<div class="card mb-4 d-print-none">
  <div class="card-body">
    <form method="get" action="laporan_jadwal.php" class="row g-2 align-items-end">
      <div class="col-md-6">
        <label class="form-label" for="bulan">Filter Bulan</label>
        <select class="form-select" id="bulan" name="bulan">
          <option value="">-- Semua Bulan --</option>
          <?php foreach ($namaBulan as $no => $nama): ?>
            <option value="<?= $no ?>" <?= $bulan === $no ? 'selected' : '' ?>><?= $nama ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Tampilkan</button>
        <a class="btn btn-outline-secondary" href="laporan_jadwal.php">Reset</a>
      </div>
    </form>
  </div>
</div>

<!-- tabel laporan -->
<div class="card">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Nama Kapal</th>
          <th>Tanggal</th>
          <th>Asal</th>
          <th>Tujuan</th>
          <th>Berangkat</th>
          <th>Tiba</th>
          <th>Status</th>
          <th class="text-end">Harga</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($daftar) === 0): ?>
          <tr>
            <td colspan="9" class="text-center text-secondary py-4">Belum ada data.</td>
          </tr>
        <?php else: ?>
          <?php $no = 1;
          foreach ($daftar as $j): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($j['nama_kapal']) ?></td>
              <td><?= date('d-m-Y', strtotime($j['tanggal'])) ?></td>
              <td><?= htmlspecialchars($j['asal']) ?></td>
              <td><?= htmlspecialchars($j['tujuan']) ?></td>
              <td><?= htmlspecialchars($j['jam_berangkat']) ?></td>
              <td><?= htmlspecialchars($j['jam_tiba']) ?></td>
              <td><?= htmlspecialchars($j['status']) ?></td>
              <td class="text-end">Rp <?= number_format((float) $j['harga'], 0, ',', '.') ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
      <tfoot class="table-light">
        <tr>
          <th colspan="8" class="text-end">TOTAL PENDAPATAN</th>
          <th class="text-end">Rp <?= number_format($total, 0, ',', '.') ?></th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>