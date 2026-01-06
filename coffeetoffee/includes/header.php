<?php
if (!isset($pageTitle)) $pageTitle = 'Coffee Toffee';
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <meta name="theme-color" content="#8b5e3c">
  <meta name="description" content="Coffee Toffee — Kopi dan toffee berkualitas dari Indonesia">
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <link rel="icon" href="assets/images/favicon.svg" sizes="any" type="image/svg+xml">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container header-inner">
    <a href="/" class="logo"><img src="assets/images/logo.svg" alt="Coffee Toffee Logo"></a>
    <nav class="main-nav" id="mainNav">
      <a href="/">Beranda</a>
      <a href="#produk">Produk</a>
      <a href="#tentang">Tentang</a>
      <a href="#kontak">Kontak</a>
    </nav>
    <div class="cta">
      <a href="#produk" class="btn btn-primary">Pesan Sekarang</a>
    </div>
    <button class="nav-toggle" id="navToggle" aria-expanded="false">☰</button>
  </div>
</header>
<main>
