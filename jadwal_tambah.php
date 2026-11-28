<?php
// Form tambah / edit jadwal.

require_once __DIR__ . '/config/database.php';

$id_jadwal = (int) ($_GET['id'] ?? 0);
$jadwal = null;
$isEdit = false;

if ($id_jadwal > 0) {
    $stmt = $koneksi->prepare("SELECT * FROM jadwal WHERE id_jadwal = ?");
    $stmt->bind_param("i", $id_jadwal);
    $stmt->execute();
    $jadwal = $stmt->get_result()->fetch_assoc();
    $isEdit = $jadwal !== false;
}

$error = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_post       = (int) ($_POST['id_jadwal'] ?? 0);
    $id_kapal      = (int) ($_POST['id_kapal'] ?? 0);
    $asal          = trim($_POST['asal'] ?? '');
    $tujuan        = trim($_POST['tujuan'] ?? '');
    $tanggal       = trim($_POST['tanggal'] ?? '');
    $jam_berangkat = trim($_POST['jam_berangkat'] ?? '');
    $jam_tiba      = trim($_POST['jam_tiba'] ?? '');
    $harga         = (float) ($_POST['harga'] ?? 0);
    $status        = $_POST['status'] ?? 'terjadwal';

    if ($id_kapal <= 0) {
        $error[] = 'Kapal wajib dipilih.';
    }
    if ($asal === '') {
        $error[] = 'Asal wajib diisi.';
    }
    if ($tujuan === '') {
        $error[] = 'Tujuan wajib diisi.';
    }
    if ($tanggal === '') {
        $error[] = 'Tanggal wajib diisi.';
    }
    if ($jam_berangkat === '') {
        $error[] = 'Jam berangkat wajib diisi.';
    }
    if ($jam_tiba === '') {
        $error[] = 'Jam tiba wajib diisi.';
    }
    if ($harga < 0) {
        $error[] = 'Harga tidak boleh negatif.';
    }
    if (!in_array($status, ['terjadwal', 'berangkat', 'selesai', 'batal'], true)) {
        $status = 'terjadwal';
    }

    if (!$error) {
        if ($id_post > 0) {
            $stmt = $koneksi->prepare("
                UPDATE jadwal
                SET id_kapal = ?, asal = ?, tujuan = ?, tanggal = ?,
                    jam_berangkat = ?, jam_tiba = ?, harga = ?, status = ?
                WHERE id_jadwal = ?
            ");
            $stmt->bind_param(
                "isssssdsi",
                $id_kapal,
                $asal,
                $tujuan,
                $tanggal,
                $jam_berangkat,
                $jam_tiba,
                $harga,
                $status,
                $id_post
            );
        } else {
            $stmt = $koneksi->prepare("
                INSERT INTO jadwal
                (id_kapal, asal, tujuan, tanggal, jam_berangkat, jam_tiba, harga, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->bind_param(
                "isssssds",
                $id_kapal,
                $asal,
                $tujuan,
                $tanggal,
                $jam_berangkat,
                $jam_tiba,
                $harga,
                $status
            );
        }

        if ($stmt->execute()) {
            header('Location: jadwal.php?pesan=' . ($id_post > 0 ? 'updated' : 'created'));
            exit;
        }

        $error[] = 'Gagal menyimpan data: ' . $stmt->error;
    }
}

$kapalList = [];
$res = $koneksi->query("SELECT id_kapal, nama_kapal, jenis FROM kapal ORDER BY nama_kapal");
if ($res) {
    while ($baris = $res->fetch_assoc()) {
        $kapalList[] = $baris;
    }
}

$nilai = static function (string $kunci) use ($jadwal): string {
    return (string) ($_POST[$kunci] ?? $jadwal[$kunci] ?? '');
};

$judul   = $isEdit ? 'Edit Jadwal' : 'Tambah Jadwal';
$halaman = 'jadwal';
require __DIR__ . '/partials/header.php';
?>

<div class="d-flex align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0"><?= $isEdit ? 'Edit Jadwal' : 'Tambah Jadwal' ?></h1>
</div>

<?php if ($error): ?>
  <div class="alert alert-danger">
    <ul class="mb-0">
      <?php foreach ($error as $pesan): ?>
        <li><?= htmlspecialchars($pesan) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<div class="card">
  <div class="card-body">
    <form method="post" action="" class="row g-3">
      <input type="hidden" name="id_jadwal" value="<?= htmlspecialchars((string) $id_jadwal) ?>">

      <div class="col-md-6">
        <label class="form-label" for="id_kapal">Kapal</label>
        <select class="form-select" id="id_kapal" name="id_kapal" required>
          <option value="">-- pilih kapal --</option>
          <?php foreach ($kapalList as $kapal): ?>
            <option value="<?= (int) $kapal['id_kapal'] ?>"
              <?= (int) $nilai('id_kapal') === (int) $kapal['id_kapal'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($kapal['nama_kapal']) ?>
              (<?= htmlspecialchars($kapal['jenis']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-3">
        <label class="form-label" for="asal">Asal</label>
        <input class="form-control" id="asal" type="text" name="asal"
               value="<?= htmlspecialchars($nilai('asal')) ?>" required>
      </div>

      <div class="col-md-3">
        <label class="form-label" for="tujuan">Tujuan</label>
        <input class="form-control" id="tujuan" type="text" name="tujuan"
               value="<?= htmlspecialchars($nilai('tujuan')) ?>" required>
      </div>

      <div class="col-md-4">
        <label class="form-label" for="tanggal">Tanggal</label>
        <input class="form-control" id="tanggal" type="date" name="tanggal"
               value="<?= htmlspecialchars($nilai('tanggal')) ?>" required>
      </div>

      <div class="col-md-4">
        <label class="form-label" for="jam_berangkat">Jam Berangkat</label>
        <input class="form-control" id="jam_berangkat" type="time" name="jam_berangkat"
               value="<?= htmlspecialchars(substr($nilai('jam_berangkat'), 0, 5)) ?>" required>
      </div>

      <div class="col-md-4">
        <label class="form-label" for="jam_tiba">Jam Tiba</label>
        <input class="form-control" id="jam_tiba" type="time" name="jam_tiba"
               value="<?= htmlspecialchars(substr($nilai('jam_tiba'), 0, 5)) ?>" required>
      </div>

      <div class="col-md-4">
        <label class="form-label" for="harga">Harga</label>
        <input class="form-control" id="harga" type="number" name="harga"
               min="0" step="0.01" value="<?= htmlspecialchars($nilai('harga') ?: '0') ?>" required>
      </div>

      <div class="col-md-4">
        <label class="form-label" for="status">Status</label>
        <select class="form-select" id="status" name="status">
          <?php foreach (['terjadwal', 'berangkat', 'selesai', 'batal'] as $opsi): ?>
            <option value="<?= $opsi ?>" <?= $nilai('status') === $opsi ? 'selected' : '' ?>>
              <?= ucfirst($opsi) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-12 d-flex gap-2">
        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-outline-secondary" href="jadwal.php">Batal</a>
      </div>
    </form>
  </div>
</div>

<?php require __DIR__ . '/partials/footer.php'; ?>
