<?php $pageTitle = $pageTitle ?? 'SIKLINIK'; ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | SIKLINIK</title>
<link rel="stylesheet" href="assets/css/style.css">
</head><body>
<header class="topbar">
  <a class="brand" href="index.php"><span class="brand-mark">✚</span><span>SIKLINIK<small>Pelayanan Antrean Klinik</small></span></a>
  <nav><a href="display.php">Display Antrean</a><?php if (loggedIn()): ?><a href="<?= $_SESSION['role']==='admin'?'admin_dashboard.php':'patient_dashboard.php' ?>">Dashboard</a><a href="logout.php">Keluar</a><?php else: ?><a href="login.php">Masuk</a><a class="nav-cta" href="register.php">Daftar Pasien</a><?php endif; ?></nav>
</header><main class="container">
