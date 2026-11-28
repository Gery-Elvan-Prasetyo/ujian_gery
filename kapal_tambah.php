<?php
// ============================================================
// ujian_kompetensi/kapal_tambah.php
// Form tambah kapal (BONUS: halaman ini sudah disediakan lengkap).
// ============================================================

require __DIR__ . '/config/database.php';

$pesan = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kode      = trim($_POST['kode_kapal'] ?? '');
    $nama      = trim($_POST['nama_kapal'] ?? '');
    $jenis     = $_POST['jenis'] ?? '';
    $kapasitas = (int) ($_POST['kapasitas'] ?? 0);
    $status    = $_POST['status'] ?? 'aktif';

    if ($kode !== '' && $nama !== '' && $jenis !== '') {
        $stmt = mysqli_prepare(
            $koneksi,
            'INSERT INTO kapal (kode_kapal, nama_kapal, jenis, kapasitas, status)
             VALUES (?, ?, ?, ?, ?)'
        );
        mysqli_stmt_bind_param($stmt, 'sssis', $kode, $nama, $jenis, $kapasitas, $status);

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header('Location: kapal.php?status=simpan');
            exit;
        }
        $pesan = mysqli_stmt_error($stmt);
        mysqli_stmt_close($stmt);
    } else {
        $pesan = 'Lengkapi semua field yang wajib diisi.';
    }
}

$judul   = 'Tambah Kapal';
$halaman = 'kapal';
require __DIR__ . '/partials/header.php';
?>

<div class="d-flex align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0">Tambah Kapal</h1>
</div>

<?php if ($pesan !== ''): ?>
  <div class="alert alert-danger"><?= htmlspecialchars($pesan) ?></div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <form method="post" class="row g-3">

      <div class="col-md-3">
        <label class="form-label" for="kode_kapal">Kode Kapal</label>
        <input class="form-control" id="kode_kapal" type="text" name="kode_kapal"
               placeholder="Contoh: KP-005" required>
      </div>

      <div class="col-md-5">
        <label class="form-label" for="nama_kapal">Nama Kapal</label>
        <input class="form-control" id="nama_kapal" type="text" name="nama_kapal"
               placeholder="Contoh: KM Kelud" required>
      </div>

      <div class="col-md-4">
        <label class="form-label" for="jenis">Jenis</label>
        <select class="form-select" id="jenis" name="jenis" required>
          <option value="">-- pilih --</option>
          <option value="Ferry">Ferry</option>
          <option value="Kargo">Kargo</option>
          <option value="Speedboat">Speedboat</option>
        </select>
      </div>

      <div class="col-md-4">
        <label class="form-label" for="kapasitas">Kapasitas (penumpang)</label>
        <input class="form-control" id="kapasitas" type="number" name="kapasitas"
               min="0" value="0" required>
      </div>

      <div class="col-md-8">
        <label class="form-label d-block">Status</label>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="status" id="st_aktif" value="aktif" checked>
          <label class="form-check-label" for="st_aktif">Aktif</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="status" id="st_perbaikan" value="perbaikan">
          <label class="form-check-label" for="st_perbaikan">Perbaikan</label>
        </div>
        <div class="form-check form-check-inline">
          <input class="form-check-input" type="radio" name="status" id="st_nonaktif" value="nonaktif">
          <label class="form-check-label" for="st_nonaktif">Nonaktif</label>
        </div>
      </div>

      <div class="col-12 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-outline-secondary" href="kapal.php">Batal</a>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
