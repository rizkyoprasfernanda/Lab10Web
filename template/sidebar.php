<?php
$menu = [
    'dashboard' => 'Home',
    'barang/list' => 'Data Barang',
    'mobil/index' => 'Data Mobil',
    'mahasiswa/index' => 'Data Mahasiswa',
    'oop/mobil' => 'Latihan Class Mobil',
    'oop/mahasiswa' => 'Latihan Class Mahasiswa',
    'form/demo' => 'Form Dinamis',
    'database/test' => 'Database OOP',
    'latihan/function' => 'Latihan Function',
    'profil' => 'Profil',
    'kontak' => 'Kontak',
];
$grupAktif = explode('/', $page ?? 'dashboard')[0];
?>
<nav>
  <?php foreach ($menu as $rute => $label): ?>
    <a href="<?= e(urlRute($rute)) ?>" class="<?= explode('/', $rute)[0] === $grupAktif ? 'aktif' : '' ?>"><?= e($label) ?></a>
  <?php endforeach; ?>
</nav>
