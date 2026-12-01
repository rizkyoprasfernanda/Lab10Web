<?php
require_once __DIR__ . '/../../class/Mobil.php';

$mobilA = new Mobil();
$mobilB = new Mobil('Hijau', 'Toyota', 250000000);
$mobilA->gantiWarna('Merah');
$daftarMobil = [
    'Mobil A setelah ganti warna' => $mobilA->tampilkanInfo(),
    'Mobil B' => $mobilB->tampilkanInfo(),
];
?>
<section class="content">
  <h2>Praktik Class dan Object: Mobil</h2>
  <p>Class <code>Mobil</code> memiliki property private, constructor, dan method. Dua object dibuat dengan nilai berbeda.</p>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Object</th><th>Merk</th><th>Warna</th><th>Harga</th></tr></thead>
      <tbody>
        <?php foreach ($daftarMobil as $label => $mobil): ?>
          <tr>
            <td><?= e($label) ?></td>
            <td><?= e($mobil['merk']) ?></td>
            <td><?= e($mobil['warna']) ?></td>
            <td><?= e(formatRupiah((float) $mobil['harga'])) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <p>Perubahan warna pada object Mobil A tidak mengubah warna object Mobil B.</p>
</section>
