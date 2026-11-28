<!-- 
// ============================================================
// ujian_kompetensi/kapal_hapus.php
// TUGAS SISWA (nilai bonus) — halaman ini masih kosong.
//
// Lengkapi halaman ini untuk MENGHAPUS data kapal.
// Alur yang benar:
//   1. Ambil id_kapal dari $_GET['id'] untuk menampilkan konfirmasi.
//   2. Tampilkan pesan: "Yakin hapus kapal ini?" + form konfirmasi (POST).
//   3. Saat form di-submit (POST), CEK DULU apakah kapal sudah dipakai:
//        SELECT COUNT(*) FROM jadwal WHERE id_kapal = ?
//   4. Kalau COUNT > 0, TOLAK (tampilkan: kapal sudah dipakai di jadwal).
//   5. Kalau COUNT = 0, baru jalankan DELETE (prepared statement),
//      lalu arahkan kembali ke kapal.php?status=simpan.
//git push
// Ingat: aksi hapus memakai POST, bukan link GET.
// Contoh pola: lihat kasirsmk/supplier_hapus.php.
// 
// Konfirmasi + proses hapus kapal.
// Kapal yang sudah dipakai di tabel jadwal tidak boleh dihapus.============================================================ -->
<?php


require __DIR__ . '/config/database.php';

$id_kapal = (int) ($_GET['id'] ?? $_POST['id_kapal'] ?? 0);
$kapal = null;
$pesan = '';

if ($id_kapal > 0) {
    $stmt = $koneksi->prepare("SELECT * FROM kapal WHERE id_kapal = ?");
    $stmt->bind_param("i", $id_kapal);
    $stmt->execute();
    $kapal = $stmt->get_result()->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $kapal) {
    $id_post = (int) ($_POST['id_kapal'] ?? 0);

    $stmt = $koneksi->prepare("SELECT COUNT(*) AS jml FROM jadwal WHERE id_kapal = ?");
    $stmt->bind_param("i", $id_post);
    $stmt->execute();
    $jml = (int) $stmt->get_result()->fetch_assoc()['jml'];

    if ($jml > 0) {
        $pesan = 'Kapal tidak bisa dihapus karena masih dipakai di ' . $jml . ' jadwal.';
    } else {
        $stmt = $koneksi->prepare("DELETE FROM kapal WHERE id_kapal = ?");
        $stmt->bind_param("i", $id_post);

        if ($stmt->execute()) {
            header('Location: kapal.php?status=hapus');
            exit;
        }
        $pesan = 'Gagal menghapus: ' . $stmt->error;
    }
}

$judul   = 'Hapus Kapal';
$halaman = 'kapal';
require __DIR__ . '/partials/header.php';
?>

<?php if (!$kapal): ?>

  <div class="alert alert-danger">Kapal tidak ditemukan.</div>
  <a class="btn btn-secondary" href="kapal.php">Kembali</a>

<?php else: ?>

  <div class="d-flex align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Hapus Kapal</h1>
  </div>

  <?php if ($pesan !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($pesan) ?></div>
  <?php endif; ?>

  <div class="card">
    <div class="card-body">
      <p class="mb-3">Yakin hapus kapal berikut? Tindakan ini tidak bisa dibatalkan.</p>

      <table class="table table-sm w-auto mb-4">
        <tr><th class="pe-4">Kode</th><td><code><?= htmlspecialchars($kapal['kode_kapal']) ?></code></td></tr>
        <tr><th class="pe-4">Nama</th><td><?= htmlspecialchars($kapal['nama_kapal']) ?></td></tr>
        <tr><th class="pe-4">Jenis</th><td><?= htmlspecialchars($kapal['jenis']) ?></td></tr>
        <tr><th class="pe-4">Status</th><td><?= htmlspecialchars($kapal['status']) ?></td></tr>
      </table>

      <form method="post" action="" class="d-flex gap-2">
        <input type="hidden" name="id_kapal" value="<?= (int) $kapal['id_kapal'] ?>">
        <button class="btn btn-danger" type="submit">Ya, Hapus</button>
        <a class="btn btn-outline-secondary" href="kapal.php">Batal</a>
      </form>
    </div>
  </div>

<?php endif; ?>

<?php require __DIR__ . '/partials/footer.php'; ?>

