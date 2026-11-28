<?php
// ============================================================
// ujian_kompetensi/jadwal.php
// Menampilkan daftar jadwal keberangkatan kapal + JOIN nama kapal
// ============================================================

require __DIR__ . '/config/database.php';

$sql = "SELECT j.*, k.nama_kapal 
        FROM jadwal j 
        JOIN kapal k ON j.id_kapal = k.id_kapal 
        ORDER BY j.tanggal DESC, j.jam_berangkat DESC";
$hasil = mysqli_query($koneksi, $sql);

$daftar = [];
if ($hasil) {
  while ($baris = mysqli_fetch_assoc($hasil)) {
    $daftar[] = $baris;
  }
}

$judul   = 'Daftar Jadwal';
$halaman = 'jadwal';
require __DIR__ . '/partials/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h3 mb-0">Daftar Jadwal Kapal</h1>
    <small class="text-secondary">Menampilkan jadwal keberangkatan kapal beserta relasi armada</small>
  </div>
  <a class="btn btn-primary" href="jadwal_tambah.php">+ Tambah Jadwal</a>
</div>

<?php if (isset($_GET['status']) && $_GET['status'] === 'simpan'): ?>
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    Data jadwal berhasil disimpan.
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
<?php endif; ?>

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead class="table-light">
        <tr>
          <th>No</th>
          <th>Nama Kapal</th>
          <th>Tanggal</th>
          <th>Asal</th>
          <th>Tujuan</th>
          <th>Jam Berangkat</th>
          <th>Jam Tiba</th>
          <th>Harga</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($daftar) === 0): ?>
          <tr>
            <td colspan="10" class="text-center text-secondary py-4">Belum ada data jadwal.</td>
          </tr>
        <?php else: ?>
          <?php $no = 1; foreach ($daftar as $j): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td class="fw-semibold"><?= htmlspecialchars($j['nama_kapal']) ?></td>
              <td><?= date('d-m-Y', strtotime($j['tanggal'])) ?></td>
              <td><?= htmlspecialchars($j['asal']) ?></td>
              <td><?= htmlspecialchars($j['tujuan']) ?></td>
              <td><?= htmlspecialchars($j['jam_berangkat']) ?></td>
              <td><?= htmlspecialchars($j['jam_tiba']) ?></td>
              <td>Rp <?= number_format((int) $j['harga'], 0, ',', '.') ?></td>
              <td>
                <?php if ($j['status'] === 'terjadwal'): ?>
                  <span class="badge text-bg-primary">Terjadwal</span>
                <?php elseif ($j['status'] === 'berangkat'): ?>
                  <span class="badge text-bg-warning text-dark">Berangkat</span>
                <?php elseif ($j['status'] === 'selesai'): ?>
                  <span class="badge text-bg-success">Selesai</span>
                <?php else: ?>
                  <span class="badge text-bg-danger">Batal</span>
                <?php endif; ?>
              </td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-primary" href="jadwal_detail.php?id=<?= (int) $j['id_jadwal'] ?>">Detail</a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
