<?php
$flash = ambilFlash();
$hasil = $db->query('SELECT id_mahasiswa, nim, nama, program_studi FROM mahasiswa ORDER BY id_mahasiswa DESC');
?>
<section class="content">
  <h2>Data Mahasiswa</h2>
  <?php if ($flash): ?><div class="alert alert-<?= e($flash['tipe']) ?>"><?= e($flash['pesan']) ?></div><?php endif; ?>
  <p><a class="tombol" href="<?= e(urlRute('mahasiswa/create')) ?>">+ Tambah Mahasiswa</a></p>
  <div class="table-wrap"><table>
    <thead><tr><th>No</th><th>NIM</th><th>Nama</th><th>Program Studi</th><th>Aksi</th></tr></thead>
    <tbody>
      <?php if (!$hasil || $hasil->num_rows === 0): ?><tr><td colspan="5">Belum ada data mahasiswa.</td></tr><?php endif; ?>
      <?php if ($hasil): $no = 1; while ($row = $hasil->fetch_assoc()): ?>
        <tr>
          <td><?= $no++ ?></td><td><?= e($row['nim']) ?></td><td><?= e($row['nama']) ?></td><td><?= e($row['program_studi']) ?></td>
          <td class="aksi">
            <a href="<?= e(urlRute('mahasiswa/edit', ['id' => (int) $row['id_mahasiswa']])) ?>">Ubah</a>
            <form method="post" action="<?= e(urlRute('mahasiswa/delete')) ?>" onsubmit="return confirm('Hapus data mahasiswa ini?');">
              <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
              <input type="hidden" name="id" value="<?= (int) $row['id_mahasiswa'] ?>">
              <button type="submit" class="btn-hapus">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endwhile; endif; ?>
    </tbody>
  </table></div>
</section>
