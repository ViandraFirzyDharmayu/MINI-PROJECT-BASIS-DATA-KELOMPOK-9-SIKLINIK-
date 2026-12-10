<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$active = $active ?? 'dashboard';
$base = $base ?? '';
$flashMessage = getFlash();
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> · <?= APP_NAME ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= $base ?>assets/css/style.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<div class="app-shell">
<aside class="sidebar" id="sidebar">
  <a class="brand" href="<?= $base ?>index.php">
    <span class="brand-mark"><svg viewBox="0 0 40 40" aria-hidden="true"><path d="M20 5v30M5 20h30M10 10l20 20M30 10L10 30" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><circle cx="20" cy="20" r="5" fill="currentColor"/></svg></span>
    <span><b>SiKlinik</b><small>Care, made clearer.</small></span>
  </a>
  <div class="side-caption">WORKSPACE</div>
  <nav class="side-nav">
    <a class="<?= $active==='dashboard'?'active':'' ?>" href="<?= $base ?>index.php"><span class="nav-icon">▦</span>Dashboard</a>
    <a class="<?= $active==='pasien'?'active':'' ?>" href="<?= $base ?>pasien/index.php"><span class="nav-icon">♙</span>Data Pasien</a>
    <a class="<?= $active==='dokter'?'active':'' ?>" href="<?= $base ?>dokter/index.php"><span class="nav-icon">✚</span>Data Dokter</a>
    <a class="<?= $active==='kunjungan'?'active':'' ?>" href="<?= $base ?>kunjungan/index.php"><span class="nav-icon">▤</span>Kunjungan</a>
    <a class="<?= $active==='laporan'?'active':'' ?>" href="<?= $base ?>laporan/index.php"><span class="nav-icon">▥</span>Laporan</a>
  </nav>
  <div class="sidebar-bottom">
    <div class="side-help"><span class="help-orb">✦</span><b>Siap melayani</b><small>Kelola informasi klinik dalam satu tempat.</small></div>
    <div class="profile-mini"><div class="avatar">A</div><div><b>Administrator</b><small>Petugas Klinik</small></div><span class="online-dot"></span></div>
  </div>
</aside>
<main class="main-area">
<header class="topbar">
  <button class="mobile-menu" id="menuToggle" aria-label="Buka menu">☰</button>
  <div class="topbar-left"><span class="eyebrow">SISTEM INFORMASI KLINIK</span><h1><?= e($pageTitle) ?></h1></div>
  <div class="topbar-right"><span class="today-pill"><i></i> Sistem aktif</span><div class="top-avatar">A</div></div>
</header>
<div class="page-content">
<?php if ($flashMessage): ?>
<div class="alert <?= e($flashMessage['type']) ?>" role="status"><span><?= $flashMessage['type']==='success'?'✓':'!' ?></span><?= e($flashMessage['message']) ?><button class="alert-close" onclick="this.parentElement.remove()">×</button></div>
<?php endif; ?>
