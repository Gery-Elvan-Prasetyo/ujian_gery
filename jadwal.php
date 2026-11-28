<?php
// Daftar jadwal + JOIN nama kapal + pencarian.

require_once __DIR__ . '/config/database.php';

$cari  = trim($_GET['cari'] ?? '');
$pesan = $_GET['pesan'] ?? '';

$sql = "
    SELECT
        j.id_jadwal,
        k.nama_kapal,
        j.asal,
        j.tujuan,
        j.tanggal,
        j.jam_berangkat,
        j.jam_tiba,
        j.harga,
        j.status
    FROM jadwal j
    INNER JOIN kapal k ON j.id_kapal = k.id_kapal
";

$params = [];
$types  = '';

if ($cari !== '') {
    $sql .= " WHERE k.nama_kapal LIKE ? OR j.asal LIKE ? OR j.tujuan LIKE ?";
    $kataKunci = '%' . $cari . '%';
    $params = [$kataKunci, $kataKunci, $kataKunci];
    $types  = 'sss';
}

$sql .= " ORDER BY j.tanggal DESC, j.jam_berangkat ASC";

$stmt = $koneksi->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$hasil = $stmt->get_result();

$judul   = 'Daftar Jadwal';
$halaman = 'jadwal';
require __DIR__ . '/partials/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h3 mb-1">Daftar Jadwal</h1>
    <p class="text-secondary mb-0">Tabel transaksi &middot; relasi ke tabel kapal</p>
  </div>
  <a class="btn btn-primary" href="jadwal_tambah.php">+ Tambah Jadwal</a>
</div>

<?php if ($pesan === 'created'): ?>
  <div class="alert alert-success">Jadwal baru berhasil disimpan.</div>
<?php elseif ($pesan === 'updated'): ?>
  <div class="alert alert-success">Jadwal berhasil diperbarui.</div>
<?php endif; ?>

<div class="card mb-4">
  <div class="card-body">
    <form method="get" action="jadwal.php" class="row g-2">
      <div class="col-md-8">
        <input class="form-control" type="text" name="cari"
               value="<?= htmlspecialchars($cari) ?>"
               placeholder="Cari nama kapal, asal, atau tujuan...">
      </div>
      <div class="col-md-4 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Cari</button>
        <?php if ($cari !== ''): ?>
          <a class="btn btn-outline-secondary" href="jadwal.php">Reset</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Nama Kapal</th>
          <th>Tanggal</th>
          <th>Asal</th>
          <th>Tujuan</th>
          <th>Berangkat</th>
          <th>Tiba</th>
          <th class="text-end">Harga</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($hasil->num_rows === 0): ?>
          <tr>
            <td colspan="9" class="text-center text-secondary py-4">
              <?= $cari !== '' ? 'Tidak ada jadwal yang cocok.' : 'Belum ada jadwal.' ?>
            </td>
          </tr>
        <?php else: ?>
          <?php while ($jadwal = $hasil->fetch_assoc()): ?>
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
            <tr>
              <td><?= htmlspecialchars($jadwal['nama_kapal']) ?></td>
              <td><?= htmlspecialchars(date('d-m-Y', strtotime($jadwal['tanggal']))) ?></td>
              <td><?= htmlspecialchars($jadwal['asal']) ?></td>
              <td><?= htmlspecialchars($jadwal['tujuan']) ?></td>
              <td><?= htmlspecialchars(substr($jadwal['jam_berangkat'], 0, 5)) ?></td>
              <td><?= htmlspecialchars(substr($jadwal['jam_tiba'], 0, 5)) ?></td>
              <td class="text-end">Rp <?= number_format((float) $jadwal['harga'], 0, ',', '.') ?></td>
              <td><span class="badge text-bg-<?= $warna ?>"><?= htmlspecialchars($jadwal['status']) ?></span></td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-primary"
                   href="jadwal_detail.php?id=<?= (int) $jadwal['id_jadwal'] ?>">Detail</a>
                <a class="btn btn-sm btn-outline-warning"
                   href="jadwal_tambah.php?id=<?= (int) $jadwal['id_jadwal'] ?>">Edit</a>
              </td>
            </tr>
          <?php endwhile; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
