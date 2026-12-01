<?php
$judulHalaman = 'Aplikasi PHP OOP dan Modular - Lab 10';
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judulHalaman) ?></title>
  <link rel="stylesheet" href="<?= e(baseUrl()) ?>assets/css/style.css">
</head>

<body>
  <div class="container">
    <header>
      <h1>Aplikasi PHP OOP dan Framework Modular</h1>
      <p>Praktikum 10 Pemrograman Web - Pengembangan Lab9Web</p>
    </header>
    <?php require __DIR__ . '/sidebar.php'; ?>
    <main>