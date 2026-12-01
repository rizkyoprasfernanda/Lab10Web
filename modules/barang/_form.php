<?php
$gambarSekarang = $gambarSekarang ?? '';
$formBarang = new Form($action, 'Simpan Data Barang');
$formBarang->addField('csrf_token', '', 'hidden', [], ['value' => csrfToken()]);
$formBarang->addField('kategori', 'Kategori', 'text', [], ['required' => true]);
$formBarang->addField('nama', 'Nama Barang', 'text', [], ['required' => true]);
$formBarang->addField('harga_beli', 'Harga Beli', 'number', [], ['min' => 0, 'step' => 'any', 'required' => true]);
$formBarang->addField('harga_jual', 'Harga Jual', 'number', [], ['min' => 0, 'step' => 'any', 'required' => true]);
$formBarang->addField('stok', 'Stok', 'number', [], ['min' => 0, 'step' => 1, 'required' => true]);
$formBarang->addField('gambar', 'Gambar ' . ($gambarSekarang !== '' ? '(kosongkan jika tidak diubah)' : ''), 'file', [], [
    'accept' => 'image/jpeg,image/png,image/gif',
    'required' => $gambarSekarang === '',
]);
?>
<section class="content">
  <h2><?= e($judul) ?></h2>
  <?php if (!empty($errors)): ?>
    <div class="alert alert-error">
      <ul>
        <?php foreach ($errors as $pesan): ?>
          <li><?= e($pesan) ?></li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <?php if ($gambarSekarang !== ''): ?>
    <p>Gambar saat ini:</p>
    <img src="<?= e(baseUrl()) ?>assets/gambar/<?= e($gambarSekarang) ?>" alt="Gambar barang" width="120">
  <?php endif; ?>

  <div class="form-barang">
    <?php $formBarang->displayForm($data, ['enctype' => 'multipart/form-data']); ?>
    <p><a href="<?= e(urlRute('barang/list')) ?>">Batal</a></p>
  </div>
</section>
