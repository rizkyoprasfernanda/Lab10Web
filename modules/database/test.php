<?php
$koneksiBerhasil = false;
$totalBarang = null;
try {
    $hasil = $db->query('SELECT COUNT(*) AS total FROM data_barang');
    if ($hasil !== false) {
        $totalBarang = (int) $hasil->fetch_assoc()['total'];
        $koneksiBerhasil = true;
    }
} catch (Throwable $e) {
    error_log($e->getMessage());
}
?>
<section class="content">
  <h2>Pengujian Class Database</h2>
  <?php if ($koneksiBerhasil): ?>
    <div class="alert alert-success">Koneksi database berhasil melalui object <code>Database</code>.</div>
    <p>Database utama yang digunakan: <strong>praktikum8</strong>, dikonfigurasi melalui <code>config/database.php</code>.</p>
    <p>Total data pada tabel <code>data_barang</code>: <strong><?= $totalBarang ?></strong></p>
    <p>Class Database menyediakan koneksi, query, dan prepared statement yang digunakan oleh modul CRUD barang, mobil, dan mahasiswa.</p>
  <?php else: ?>
    <div class="alert alert-error">Query pengujian gagal. Periksa konfigurasi database, service MySQL, dan tabel data_barang.</div>
  <?php endif; ?>
  <p>Tabel <code>mobil</code> dan <code>mahasiswa</code> ditambahkan pada database <code>praktikum8</code> sesuai rancangan pada laporan Praktikum 10.</p>
</section>
