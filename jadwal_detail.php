<?php
// Detail satu jadwal + data kapal.

require_once __DIR__ . '/config/database.php';

$id_jadwal = (int) ($_GET['id'] ?? 0);

$stmt = $koneksi->prepare("
    SELECT
        j.id_jadwal,
        j.asal,
        j.tujuan,
        j.tanggal,
        j.jam_berangkat,
        j.jam_tiba,
        j.harga,
        j.status,
        k.kode_kapal,
        k.nama_kapal,
        k.jenis,
        k.kapasitas,
        k.status AS status_kapal
    FROM jadwal j
    INNER JOIN kapal k ON j.id_kapal = k.id_kapal
    WHERE j.id_jadwal = ?
");
$stmt->bind_param("i", $id_jadwal);
$stmt->execute();
$jadwal = $stmt->get_result()->fetch_assoc();

$judul   = 'Detail Jadwal';
$halaman = 'jadwal';
require __DIR__ . '/partials/header.php';
?>

<?php if (!$jadwal): ?>

  <div class="alert alert-danger">Jadwal tidak ditemukan. ID tidak valid atau data sudah dihapus.</div>
  <a class="btn btn-secondary" href="jadwal.php">Kembali ke Jadwal</a>

<?php else: ?>

  <?php
  $warna = 'secondary';
  if ($jadwal['status'] === 'terjadwal') {
      $warna = 'primary';
  } elseif ($jadwal['status'] === 'berangkat') {
      $warna = 'info';
  } elseif ($jadwal['status'] === 'selesai') {
      $warna = 'success';
  } elseif ($jadwal['status'] === 'batal') {
      $warna = 'danger';
  }
  ?>

  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Detail Jadwal #<?= (int) $jadwal['id_jadwal'] ?></h1>
    <div class="d-flex gap-2">
      <a class="btn btn-outline-warning"
         href="jadwal_tambah.php?id=<?= (int) $jadwal['id_jadwal'] ?>">Edit</a>
      <a class="btn btn-outline-secondary" href="jadwal.php">Kembali</a>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-md-6">
      <div class="card h-100">
        <div class="card-header fw-semibold">Kapal</div>
        <div class="card-body">
          <table class="table table-sm mb-0">
            <tr><th class="w-50">Kode</th><td><code><?= htmlspecialchars($jadwal['kode_kapal']) ?></code></td></tr>
            <tr><th>Nama</th><td><?= htmlspecialchars($jadwal['nama_kapal']) ?></td></tr>
            <tr><th>Jenis</th><td><?= htmlspecialchars($jadwal['jenis']) ?></td></tr>
            <tr><th>Kapasitas</th><td><?= number_format((int) $jadwal['kapasitas'], 0, ',', '.') ?> penumpang</td></tr>
            <tr><th>Status Kapal</th><td><?= htmlspecialchars($jadwal['status_kapal']) ?></td></tr>
          </table>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card h-100">
        <div class="card-header fw-semibold">Perjalanan</div>
        <div class="card-body">
          <table class="table table-sm mb-0">
            <tr><th class="w-50">Asal</th><td><?= htmlspecialchars($jadwal['asal']) ?></td></tr>
            <tr><th>Tujuan</th><td><?= htmlspecialchars($jadwal['tujuan']) ?></td></tr>
            <tr><th>Tanggal</th><td><?= htmlspecialchars(date('d-m-Y', strtotime($jadwal['tanggal']))) ?></td></tr>
            <tr><th>Jam Berangkat</th><td><?= htmlspecialchars(substr($jadwal['jam_berangkat'], 0, 5)) ?></td></tr>
            <tr><th>Jam Tiba</th><td><?= htmlspecialchars(substr($jadwal['jam_tiba'], 0, 5)) ?></td></tr>
            <tr><th>Harga</th><td>Rp <?= number_format((float) $jadwal['harga'], 0, ',', '.') ?></td></tr>
            <tr>
              <th>Status</th>
              <td><span class="badge text-bg-<?= $warna ?>"><?= htmlspecialchars($jadwal['status']) ?></span></td>
            </tr>
          </table>
        </div>
      </div>
    </div>
  </div>

<?php endif; ?>

<?php require __DIR__ . '/partials/footer.php'; ?>
