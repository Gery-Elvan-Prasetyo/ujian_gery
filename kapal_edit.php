<!-- 
// ============================================================
// ujian_kompetensi/kapal_edit.php
// TUGAS SISWA (nilai bonus) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MENGUBAH data kapal.
// Alur yang benar:
//   1. Ambil id_kapal dari $_GET['id'].
//   2. SELECT data kapal berdasarkan id (prepared statement).
//   3. Tampilkan form yang SUDAH TERISI .
//   4. Saat form di-submit (POST), jalankan UPDATE (prepared statement),
//      lalu arahkan kembali ke kapal.php?status=simpan.
//
// Contoh pola: lihat kasirsmk/produk_edit.php dan contoh.php.
// ============================================================ -->
<?php
// Form edit kapal.

require __DIR__ . '/config/database.php';

$id_kapal = (int) ($_GET['id'] ?? 0);
$kapal = null;
$pesan = '';

if ($id_kapal > 0) {
    $stmt = $koneksi->prepare("SELECT * FROM kapal WHERE id_kapal = ?");
    $stmt->bind_param("i", $id_kapal);
    $stmt->execute();
    $kapal = $stmt->get_result()->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_post   = (int) ($_POST['id_kapal'] ?? 0);
    $kode      = trim($_POST['kode_kapal'] ?? '');
    $nama      = trim($_POST['nama_kapal'] ?? '');
    $jenis     = $_POST['jenis'] ?? '';
    $kapasitas = (int) ($_POST['kapasitas'] ?? 0);
    $status    = $_POST['status'] ?? 'aktif';

    if ($id_post <= 0) {
        $pesan = 'Data kapal tidak ditemukan.';
    } elseif ($kode === '' || $nama === '' || $jenis === '') {
        $pesan = 'Lengkapi semua field yang wajib diisi.';
    } else {
        $stmt = $koneksi->prepare("
            UPDATE kapal
            SET kode_kapal = ?, nama_kapal = ?, jenis = ?, kapasitas = ?, status = ?
            WHERE id_kapal = ?
        ");
        $stmt->bind_param("sssisi", $kode, $nama, $jenis, $kapasitas, $status, $id_post);

        if ($stmt->execute()) {
            header('Location: kapal.php?status=simpan');
            exit;
        }
        $pesan = 'Gagal menyimpan: ' . $stmt->error;
    }
}

$judul   = 'Edit Kapal';
$halaman = 'kapal';
require __DIR__ . '/partials/header.php';
?>

<?php if (!$kapal): ?>

  <div class="alert alert-danger">Kapal tidak ditemukan.</div>
  <a class="btn btn-secondary" href="kapal.php">Kembali</a>

<?php else: ?>

  <?php
  $nilai = static function (string $kunci) use ($kapal): string {
      return (string) ($_POST[$kunci] ?? $kapal[$kunci] ?? '');
  };
  ?>

  <div class="d-flex align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Edit Kapal</h1>
  </div>

  <?php if ($pesan !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($pesan) ?></div>
  <?php endif; ?>

  <div class="card">
    <div class="card-body">
      <form method="post" action="" class="row g-3">
        <input type="hidden" name="id_kapal" value="<?= (int) $kapal['id_kapal'] ?>">

        <div class="col-md-3">
          <label class="form-label" for="kode_kapal">Kode Kapal</label>
          <input class="form-control" id="kode_kapal" type="text" name="kode_kapal"
                 value="<?= htmlspecialchars($nilai('kode_kapal')) ?>" required>
        </div>

        <div class="col-md-5">
          <label class="form-label" for="nama_kapal">Nama Kapal</label>
          <input class="form-control" id="nama_kapal" type="text" name="nama_kapal"
                 value="<?= htmlspecialchars($nilai('nama_kapal')) ?>" required>
        </div>

        <div class="col-md-4">
          <label class="form-label" for="jenis">Jenis</label>
          <select class="form-select" id="jenis" name="jenis" required>
            <?php foreach (['Ferry', 'Kargo', 'Speedboat'] as $opsi): ?>
              <option value="<?= $opsi ?>" <?= $nilai('jenis') === $opsi ? 'selected' : '' ?>>
                <?= $opsi ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label" for="kapasitas">Kapasitas (penumpang)</label>
          <input class="form-control" id="kapasitas" type="number" name="kapasitas"
                 min="0" value="<?= htmlspecialchars($nilai('kapasitas') ?: '0') ?>" required>
        </div>

        <div class="col-md-8">
          <label class="form-label d-block">Status</label>
          <?php foreach (['aktif' => 'Aktif', 'perbaikan' => 'Perbaikan', 'nonaktif' => 'Nonaktif'] as $val => $label): ?>
            <div class="form-check form-check-inline">
              <input class="form-check-input" type="radio" name="status"
                     id="st_<?= $val ?>" value="<?= $val ?>"
                     <?= $nilai('status') === $val ? 'checked' : '' ?>>
              <label class="form-check-label" for="st_<?= $val ?>"><?= $label ?></label>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="col-12 d-flex gap-2">
          <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
          <a class="btn btn-outline-secondary" href="kapal.php">Batal</a>
        </div>
      </form>
    </div>
  </div>

<?php endif; ?>

<?php require __DIR__ . '/partials/footer.php'; ?>

