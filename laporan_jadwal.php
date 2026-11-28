<?php
// ============================================================
// ujian_kompetensi/laporan_jadwal.php
// TUGAS SISWA (wajib) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MEMBUAT LAPORAN JADWAL.
// Alur yang benar:
//   1. require config/database.php.
//   2. SELECT daftar kapal untuk dropdown filter.
//   3. SELECT jadwal + JOIN kapal; bila filter kapal dipilih,
//      tambahkan WHERE id_kapal = ? (prepared statement).
//   4. Tampilkan tabel laporan + total pendapatan (SUM harga).
//   5. Tambahkan tombol "Cetak" (window.print()).
//
// Contoh pola: lihat contoh_laporan.php (filter + JOIN + total + cetak).
// ============================================================
require_once __DIR__ . '/config/database.php';

$filterId = (int) ($_GET['id_kapal'] ?? 0);

$kapalList = [];
$r = $koneksi->query("SELECT id_kapal, nama_kapal FROM kapal ORDER BY nama_kapal");
if ($r) {
    while ($b = $r->fetch_assoc()) {
        $kapalList[] = $b;
    }
}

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

if ($filterId > 0) {
    $sql .= " WHERE j.id_kapal = ?";
}

$sql .= " ORDER BY j.tanggal DESC, j.jam_berangkat ASC";

$stmt = $koneksi->prepare($sql);
if ($filterId > 0) {
    $stmt->bind_param("i", $filterId);
}
$stmt->execute();
$hasil = $stmt->get_result();

$daftar = [];
$total  = 0.0;
while ($b = $hasil->fetch_assoc()) {
    $daftar[] = $b;
    $total   += (float) $b['harga'];
}

$judul   = 'Laporan Jadwal';
$halaman = 'laporan';
require __DIR__ . '/partials/header.php';
?>

<div class="d-print-none d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h3 mb-1">Laporan Jadwal</h1>
    <p class="text-secondary mb-0">Filter per kapal &middot; total pendapatan</p>
  </div>
  <button class="btn btn-outline-primary" onclick="window.print()">Cetak</button>
</div>

<div class="card mb-4 d-print-none">
  <div class="card-body">
    <form method="get" action="laporan_jadwal.php" class="row g-2 align-items-end">
      <div class="col-md-6">
        <label class="form-label" for="id_kapal">Filter Kapal</label>
        <select class="form-select" id="id_kapal" name="id_kapal">
          <option value="">-- semua kapal --</option>
          <?php foreach ($kapalList as $kapal): ?>
            <option value="<?= (int) $kapal['id_kapal'] ?>"
              <?= $filterId === (int) $kapal['id_kapal'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($kapal['nama_kapal']) ?>
            </option>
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

<div class="card">
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Tanggal</th>
          <th>Kapal</th>
          <th>Rute</th>
          <th>Berangkat</th>
          <th>Tiba</th>
          <th>Status</th>
          <th class="text-end">Harga</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($daftar) === 0): ?>
          <tr><td colspan="8" class="text-center text-secondary py-4">Belum ada data jadwal.</td></tr>
        <?php else: ?>
          <?php foreach ($daftar as $b): ?>
            <tr>
              <td><?= (int) $b['id_jadwal'] ?></td>
              <td><?= htmlspecialchars(date('d-m-Y', strtotime($b['tanggal']))) ?></td>
              <td><?= htmlspecialchars($b['nama_kapal']) ?></td>
              <td><?= htmlspecialchars($b['asal']) ?> &rarr; <?= htmlspecialchars($b['tujuan']) ?></td>
              <td><?= htmlspecialchars(substr($b['jam_berangkat'], 0, 5)) ?></td>
              <td><?= htmlspecialchars(substr($b['jam_tiba'], 0, 5)) ?></td>
              <td><?= htmlspecialchars($b['status']) ?></td>
              <td class="text-end">Rp <?= number_format((float) $b['harga'], 0, ',', '.') ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
      <tfoot class="table-light">
        <tr>
          <th colspan="7" class="text-end">TOTAL PENDAPATAN</th>
          <th class="text-end">Rp <?= number_format($total, 0, ',', '.') ?></th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<div class="alert alert-info mt-4 mb-0 small d-print-none">
  Total dihitung dari penjumlahan kolom <code>harga</code> pada data yang tampil
  (sesuai filter kapal).
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
