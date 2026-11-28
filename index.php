<?php

require_once __DIR__ . '/config/database.php';

$kapalAktif = 0;
$r = $koneksi->query("SELECT COUNT(*) AS total FROM kapal WHERE status = 'aktif'");
if ($r) {
    $kapalAktif = (int) $r->fetch_assoc()['total'];
}

$jadwalBulanIni = 0;
$r = $koneksi->query("
    SELECT COUNT(*) AS total
    FROM jadwal
    WHERE MONTH(tanggal) = MONTH(CURDATE())
      AND YEAR(tanggal) = YEAR(CURDATE())
");
if ($r) {
    $jadwalBulanIni = (int) $r->fetch_assoc()['total'];
}

$terdekat = $koneksi->query("
    SELECT j.tanggal, j.jam_berangkat, j.asal, j.tujuan, j.status, k.nama_kapal
    FROM jadwal j
    INNER JOIN kapal k ON j.id_kapal = k.id_kapal
    WHERE j.tanggal >= CURDATE()
    ORDER BY j.tanggal ASC, j.jam_berangkat ASC
    LIMIT 5
");

$judul   = 'Dashboard';
$halaman = 'dashboard';
require __DIR__ . '/partials/header.php';
?>

<h1 class="h3 mb-1">Dashboard</h1>
<p class="text-secondary mb-4">Ringkasan data penjadwalan kapal.</p>

<div class="row g-3 mb-4">
  <div class="col-md-6">
    <div class="card text-bg-primary border-0 h-100">
      <div class="card-body">
        <div class="text-uppercase small opacity-75">Kapal Aktif</div>
        <div class="display-6 fw-bold"><?= $kapalAktif ?></div>
        <div class="small opacity-75">COUNT(*) &middot; kapal berstatus aktif</div>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="card text-bg-warning border-0 h-100">
      <div class="card-body">
        <div class="text-uppercase small opacity-75">Jadwal Bulan Ini</div>
        <div class="display-6 fw-bold"><?= $jadwalBulanIni ?></div>
        <div class="small opacity-75">COUNT(*) &middot; filter bulan berjalan</div>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span class="fw-semibold">Jadwal Terdekat</span>
    <a class="btn btn-sm btn-outline-primary" href="jadwal.php">Lihat Semua</a>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Tanggal</th>
          <th>Jam</th>
          <th>Kapal</th>
          <th>Rute</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!$terdekat || $terdekat->num_rows === 0): ?>
          <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada jadwal mendatang.</td></tr>
        <?php else: ?>
          <?php while ($b = $terdekat->fetch_assoc()): ?>
            <tr>
              <td><?= htmlspecialchars(date('d-m-Y', strtotime($b['tanggal']))) ?></td>
              <td><?= htmlspecialchars(substr($b['jam_berangkat'], 0, 5)) ?></td>
              <td><?= htmlspecialchars($b['nama_kapal']) ?></td>
              <td><?= htmlspecialchars($b['asal']) ?> &rarr; <?= htmlspecialchars($b['tujuan']) ?></td>
              <td><?= htmlspecialchars($b['status']) ?></td>
            </tr>
          <?php endwhile; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
