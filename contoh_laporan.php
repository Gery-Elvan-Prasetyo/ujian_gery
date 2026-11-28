<?php


mysqli_report(MYSQLI_REPORT_OFF);

// ------------------------------------------------------------
// 1) KONEKSI + BUAT DATABASE CONTOH (sama seperti contoh.php)
// ------------------------------------------------------------
$koneksi = mysqli_connect('localhost', 'root', '');
if (!$koneksi) {
    die('MySQL tidak menyala. Nyalakan XAMPP/Laragon dulu.');
}
mysqli_query($koneksi, "CREATE DATABASE IF NOT EXISTS db_contoh CHARACTER SET utf8mb4");
mysqli_select_db($koneksi, 'db_contoh');

mysqli_query($koneksi, "
    CREATE TABLE IF NOT EXISTS produk (
        id    INT AUTO_INCREMENT PRIMARY KEY,
        nama  VARCHAR(50) NOT NULL,
        harga INT NOT NULL DEFAULT 0
    )
");
mysqli_query($koneksi, "
    CREATE TABLE IF NOT EXISTS pembelian (
        id        INT AUTO_INCREMENT PRIMARY KEY,
        id_produk INT NOT NULL,
        tanggal   DATE NOT NULL,
        jam       TIME NOT NULL,
        jumlah    INT NOT NULL DEFAULT 1,
        metode    ENUM('tunai','transfer') DEFAULT 'tunai',
        FOREIGN KEY (id_produk) REFERENCES produk (id)
    )
");
mysqli_set_charset($koneksi, 'utf8mb4');

$cek = mysqli_query($koneksi, "SELECT COUNT(*) AS jml FROM produk");
$baris = mysqli_fetch_assoc($cek);
if ((int) $baris['jml'] === 0) {
    mysqli_query($koneksi, "INSERT INTO produk (nama, harga) VALUES
        ('Indomie Goreng', 4200),
        ('Teh Botol 350ml', 5000),
        ('Beras 5 kg', 62000)");
}

// ------------------------------------------------------------
// 2) FILTER (dropdown produk)
// ------------------------------------------------------------
$filterId = (int) ($_GET['id_produk'] ?? 0);

// ------------------------------------------------------------
// 3) QUERY LAPORAN (JOIN + WHERE bila difilter)
// ------------------------------------------------------------
if ($filterId > 0) {
    $stmt = mysqli_prepare($koneksi,
        "SELECT p.*, pr.nama AS nama_produk, pr.harga
         FROM pembelian p
         JOIN produk pr ON p.id_produk = pr.id
         WHERE p.id_produk = ?
         ORDER BY p.tanggal, p.id");
    mysqli_stmt_bind_param($stmt, 'i', $filterId);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
} else {
    $hasil = mysqli_query($koneksi,
        "SELECT p.*, pr.nama AS nama_produk, pr.harga
         FROM pembelian p
         JOIN produk pr ON p.id_produk = pr.id
         ORDER BY p.tanggal, p.id");
}

$daftar = [];
if ($hasil) {
    while ($b = mysqli_fetch_assoc($hasil)) {
        $daftar[] = $b;
    }
}

// dropdown produk untuk filter
$produk = [];
$r = mysqli_query($koneksi, "SELECT id, nama FROM produk ORDER BY nama");
if ($r) {
    while ($b = mysqli_fetch_assoc($r)) {
        $produk[] = $b;
    }
}

// ------------------------------------------------------------
// 4) TOTAL (penjumlahan) — akumulasi subtotal
// ------------------------------------------------------------
$total = 0;
foreach ($daftar as $b) {
    $total += (int) $b['harga'] * (int) $b['jumlah'];
}

$judul   = 'Contoh Laporan Penjualan';
$halaman = 'laporan';
require __DIR__ . '/partials/header.php';
?>

<div class="d-print-none d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <span class="badge text-bg-warning mb-2">Contoh — topik berbeda dari ujian</span>
    <h1 class="h3 mb-0">Laporan Penjualan</h1>
  </div>
  <button class="btn btn-outline-primary" onclick="window.print()">Cetak</button>
</div>

<!-- Filter (dropdown) -->
<div class="card mb-4 d-print-none">
  <div class="card-body">
    <form method="get" action="contoh_laporan.php" class="row g-2 align-items-end">
      <div class="col-md-6">
        <label class="form-label" for="id_produk">Filter Produk</label>
        <select class="form-select" id="id_produk" name="id_produk">
          <option value="">-- semua produk --</option>
          <?php foreach ($produk as $pr): ?>
            <option value="<?= (int) $pr['id'] ?>" <?= $filterId === (int) $pr['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($pr['nama']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Tampilkan</button>
        <a class="btn btn-outline-secondary" href="contoh_laporan.php">Reset</a>
      </div>
    </form>
  </div>
</div>

<!-- Tabel laporan -->
<div class="card">
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead class="table-light">
        <tr>
          <th>#</th>
          <th>Tanggal</th>
          <th>Produk</th>
          <th class="text-end">Harga</th>
          <th class="text-end">Jumlah</th>
          <th class="text-end">Subtotal</th>
        </tr>
      </thead>
      <tbody>
        <?php if (count($daftar) === 0): ?>
          <tr><td colspan="6" class="text-center text-secondary py-4">Belum ada data.</td></tr>
        <?php else: ?>
          <?php foreach ($daftar as $b): ?>
            <tr>
              <td><?= (int) $b['id'] ?></td>
              <td><?= date('d-m-Y', strtotime($b['tanggal'])) ?></td>
              <td><?= htmlspecialchars($b['nama_produk']) ?></td>
              <td class="text-end">Rp <?= number_format((int) $b['harga'], 0, ',', '.') ?></td>
              <td class="text-end"><?= (int) $b['jumlah'] ?></td>
              <td class="text-end">Rp <?= number_format((int) $b['harga'] * (int) $b['jumlah'], 0, ',', '.') ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
      <tfoot class="table-light">
        <tr>
          <th colspan="5" class="text-end">TOTAL</th>
          <th class="text-end">Rp <?= number_format($total, 0, ',', '.') ?></th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<div class="alert alert-info mt-4 mb-0 small d-print-none">
  <strong>Perhatikan pola:</strong> filter (dropdown) &rarr; query JOIN &rarr;
  tabel &rarr; total (penjumlahan) &rarr; tombol cetak. Untuk ujian, terapkan
  pola ini ke <strong>laporan jadwal kapal</strong> (<code>laporan_jadwal.php</code>).
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
