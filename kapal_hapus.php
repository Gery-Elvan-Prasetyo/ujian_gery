<?php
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
//
// Ingat: aksi hapus memakai POST, bukan link GET.
// Contoh pola: lihat kasirsmk/supplier_hapus.php.
// ============================================================
?>
