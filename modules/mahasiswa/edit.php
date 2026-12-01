<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: 0;
$stmt = $db->prepare('SELECT nim, nama, program_studi FROM mahasiswa WHERE id_mahasiswa = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$mahasiswa = $stmt->get_result()->fetch_assoc();
if (!$mahasiswa) {
  setFlash('error', 'Data mahasiswa tidak ditemukan.');
  alihkan('mahasiswa/index');
}
$values = $mahasiswa;
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $values = ['nim' => ambilPost('nim'), 'nama' => ambilPost('nama'), 'program_studi' => ambilPost('program_studi')];
  if (!verifikasiCsrf($_POST['csrf_token'] ?? null)) $errors[] = 'Token keamanan tidak valid.';
  if (in_array('', $values, true)) $errors[] = 'NIM, nama, dan program studi wajib diisi.';
  if (!$errors) {
    $stmt = $db->prepare('UPDATE mahasiswa SET nim = ?, nama = ?, program_studi = ? WHERE id_mahasiswa = ?');
    $nim = $values['nim'];
    $nama = $values['nama'];
    $prodi = $values['program_studi'];
    $stmt->bind_param('sssi', $nim, $nama, $prodi, $id);
    if ($stmt->execute()) {
      setFlash('success', 'Data mahasiswa berhasil diperbarui.');
      alihkan('mahasiswa/index');
    }
    $errors[] = $stmt->errno === 1062 ? 'NIM sudah digunakan mahasiswa lain.' : 'Data mahasiswa gagal diperbarui.';
  }
}
$form = new Form(urlRute('mahasiswa/edit', ['id' => $id]), 'Perbarui Mahasiswa');
$form->addField('nim', 'NIM', 'text', [], ['required' => true, 'maxlength' => 20]);
$form->addField('nama', 'Nama Lengkap', 'text', [], ['required' => true, 'maxlength' => 100]);
$form->addField('program_studi', 'Program Studi', 'text', [], ['required' => true, 'maxlength' => 100]);
?>
<section class="content">
  <h2>Ubah Mahasiswa</h2>
  <?php foreach ($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>
  <form method="post" action="<?= e(urlRute('mahasiswa/edit', ['id' => $id])) ?>">
    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
    <?php $form->displayFields($values); ?><button type="submit">Perbarui Mahasiswa</button>
  </form>
  <p><a href="<?= e(urlRute('mahasiswa/index')) ?>">Kembali ke data mahasiswa</a></p>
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