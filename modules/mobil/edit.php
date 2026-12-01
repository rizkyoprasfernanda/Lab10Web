<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$stmt = $db->prepare('SELECT merk, warna, harga FROM mobil WHERE id_mobil = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$mobil = $stmt->get_result()->fetch_assoc();
if (!$mobil) {
  setFlash('error', 'Data mobil tidak ditemukan.');
  alihkan('mobil/index');
}
$values = $mobil;
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $values = ['merk' => ambilPost('merk'), 'warna' => ambilPost('warna'), 'harga' => ambilPost('harga')];
  if (!verifikasiCsrf($_POST['csrf_token'] ?? null)) $errors[] = 'Token keamanan tidak valid.';
  if ($values['merk'] === '' || $values['warna'] === '') $errors[] = 'Merk dan warna wajib diisi.';
  if (!is_numeric($values['harga']) || (float) $values['harga'] < 0) $errors[] = 'Harga harus berupa angka tidak negatif.';
  if (!$errors) {
    $stmt = $db->prepare('UPDATE mobil SET merk = ?, warna = ?, harga = ? WHERE id_mobil = ?');
    $merk = $values['merk'];
    $warna = $values['warna'];
    $harga = (float) $values['harga'];
    $stmt->bind_param('ssdi', $merk, $warna, $harga, $id);
    if ($stmt->execute()) {
      setFlash('success', 'Data mobil berhasil diperbarui.');
      alihkan('mobil/index');
    }
    $errors[] = 'Data mobil gagal diperbarui.';
  }
}
$form = new Form(urlRute('mobil/edit', ['id' => $id]), 'Perbarui Mobil');
$form->addField('merk', 'Merk Mobil', 'text', [], ['required' => true]);
$form->addField('warna', 'Warna', 'text', [], ['required' => true]);
$form->addField('harga', 'Harga', 'number', [], ['min' => '0', 'step' => '0.01', 'required' => true]);
?>
<section class="content">
  <h2>Ubah Mobil</h2>
  <?php foreach ($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>
  <form method="post" action="<?= e(urlRute('mobil/edit', ['id' => $id])) ?>">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <?php $form->displayFields($values); ?><button type="submit">Perbarui Mobil</button>
  </form>
  <p><a href="<?= e(urlRute('mobil/index')) ?>">Kembali ke data mobil</a></p>
</section>

<style>
  /* Form Mobil dan Mahasiswa */
  .content form {
    max-width: 650px;
    margin-top: 15px;
    padding: 20px;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 6px;
  }

  .content form label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
  }

  .content form input:not([type="hidden"]) {
    width: 100%;
    padding: 9px 10px;
    margin-bottom: 15px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
  }

  .content form input:focus {
    outline: none;
    border-color: #696cff;
  }

  .content form button,
  .content form input[type="submit"] {
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    background: #696cff;
    color: white;
    cursor: pointer;
  }

  .content form button:hover {
    background: #5558e8;
  }

  .content>p a {
    color: #696cff;
    text-decoration: none;
  }
</style>