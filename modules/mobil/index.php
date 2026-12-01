<?php
$flash = ambilFlash();
$hasil = $db->query('SELECT id_mobil, merk, warna, harga FROM mobil ORDER BY id_mobil DESC');
?>
<section class="content">
  <h2>Data Mobil</h2>
  <?php if ($flash): ?><div class="alert alert-<?= e($flash['tipe']) ?>"><?= e($flash['pesan']) ?></div><?php endif; ?>
  <p><a class="tombol" href="<?= e(urlRute('mobil/create')) ?>">+ Tambah Mobil</a></p>
  <div class="table-wrap"><table>
    <thead><tr><th>No</th><th>Merk</th><th>Warna</th><th>Harga</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php if (!$hasil || $hasil->num_rows === 0): ?><tr><td colspan="5">Belum ada data mobil.</td></tr><?php endif; ?>
      <?php if ($hasil): $no = 1; while ($row = $hasil->fetch_assoc()): ?>
        <tr>
          <td><?= $no++ ?></td><td><?= e($row['merk']) ?></td><td><?= e($row['warna']) ?></td>
          <td><?= e(formatRupiah((float) $row['harga'])) ?></td>
          <td class="aksi">
            <a href="<?= e(urlRute('mobil/edit', ['id' => (int) $row['id_mobil']])) ?>">Ubah</a>
            <form method="post" action="<?= e(urlRute('mobil/delete')) ?>" onsubmit="return confirm('Hapus data mobil ini?');">
              <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
              <input type="hidden" name="id" value="<?= (int) $row['id_mobil'] ?>">
              <button type="submit" class="btn-hapus">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endwhile; endif; ?>
    </tbody>
  </table></div>
</section>
