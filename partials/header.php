<?php
// ============================================================
// ujian_kompetensi/partials/header.php
// Navbar bersama + pembuka container.

// Cara pakai di tiap halaman:
//   $judul   = 'Judul Halaman';   // wajib di-set sebelum require
//   $halaman = 'kapal';           // untuk menandai menu aktif
//   require __DIR__ . '/partials/header.php';
// ============================================================

$judul   = $judul ?? 'Penjadwalan Kapal';
$halaman = $halaman ?? '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($judul) ?> - Penjadwalan Kapal</title>
  <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">Penjadwalan Kapal</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
              data-bs-target="#menuUtama" aria-controls="menuUtama"
              aria-expanded="false" aria-label="Buka menu">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="menuUtama">
        <ul class="navbar-nav me-auto">
          <li class="nav-item">
            <a class="nav-link <?= $halaman === 'dashboard' ? 'active' : '' ?>" href="index.php">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $halaman === 'kapal' ? 'active' : '' ?>" href="kapal.php">Kapal</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $halaman === 'jadwal' ? 'active' : '' ?>" href="jadwal.php">Jadwal</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $halaman === 'laporan' ? 'active' : '' ?>" href="laporan_jadwal.php">Laporan</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
  <main class="container py-4">
