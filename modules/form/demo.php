<?php
$nilaiForm = $_SERVER['REQUEST_METHOD'] === 'POST' ? $_POST : [];
unset($nilaiForm['password']);
$pesanForm = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifikasiCsrf($_POST['csrf_token'] ?? null)) {
        $pesanForm = 'Token keamanan tidak valid. Muat ulang halaman lalu coba lagi.';
    }
    $nama = is_string($_POST['nama'] ?? null) ? trim($_POST['nama']) : '';
    $email = is_string($_POST['email'] ?? null) ? trim($_POST['email']) : '';
    if ($pesanForm === '' && ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL))) {
        $pesanForm = 'Nama wajib diisi dan email harus valid.';
    } elseif ($pesanForm === '') {
        $pesanForm = 'Data form berhasil diterima. Periksa kembali hasil di bawah.';
    }
}

$formDemo = new Form(urlRute('form/demo'), 'Kirim Form');
$formDemo->addField('csrf_token', '', 'hidden', [], ['value' => csrfToken()]);
$formDemo->addField('nama', 'Nama Lengkap', 'text', [], ['required' => true, 'placeholder' => 'Masukkan nama']);
$formDemo->addField('email', 'Email', 'email', [], ['required' => true, 'placeholder' => 'nama@email.com']);
$formDemo->addField('password', 'Password', 'password', [], ['required' => true]);
$formDemo->addField('tanggal_lahir', 'Tanggal Lahir', 'date');
$formDemo->addField('jenis_kelamin', 'Jenis Kelamin', 'radio', ['L' => 'Laki-laki', 'P' => 'Perempuan']);
$formDemo->addField('agama', 'Agama', 'select', [
    '' => '-- Pilih Agama --',
    'Islam' => 'Islam',
    'Kristen' => 'Kristen',
    'Katolik' => 'Katolik',
    'Hindu' => 'Hindu',
    'Buddha' => 'Buddha',
]);
$formDemo->addField('hobi', 'Hobi', 'checkbox', [
    'Membaca' => 'Membaca',
    'Coding' => 'Coding',
    'Traveling' => 'Traveling',
]);
$formDemo->addField('alamat', 'Alamat Lengkap', 'textarea', [], ['rows' => 4, 'placeholder' => 'Masukkan alamat']);
?>
<section class="content">
  <h2>Class Form Dinamis</h2>
  <p>Form dibuat melalui class <code>Form</code> dengan tipe text, email, password, date, radio, select, checkbox, dan textarea.</p>
  <?php if ($pesanForm !== ''): ?>
    <div class="alert <?= strpos($pesanForm, 'valid') !== false ? 'alert-error' : 'alert-success' ?>"><?= e($pesanForm) ?></div>
  <?php endif; ?>
  <div class="form-barang">
    <?php $formDemo->displayForm($nilaiForm); ?>
  </div>
  <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <h3>Data yang diterima</h3>
    <ul>
      <li>Nama: <?= e(is_string($_POST['nama'] ?? null) ? $_POST['nama'] : '') ?></li>
      <li>Email: <?= e(is_string($_POST['email'] ?? null) ? $_POST['email'] : '') ?></li>
      <li>Tanggal lahir: <?= e(is_string($_POST['tanggal_lahir'] ?? null) ? $_POST['tanggal_lahir'] : '') ?></li>
      <li>Jenis kelamin: <?= e(is_string($_POST['jenis_kelamin'] ?? null) ? $_POST['jenis_kelamin'] : '') ?></li>
      <li>Agama: <?= e(is_string($_POST['agama'] ?? null) ? $_POST['agama'] : '') ?></li>
      <li>Hobi: <?= e(implode(', ', array_filter(is_array($_POST['hobi'] ?? null) ? $_POST['hobi'] : [], 'is_string'))) ?></li>
      <li>Alamat: <?= e(is_string($_POST['alamat'] ?? null) ? $_POST['alamat'] : '') ?></li>
    </ul>
    <p>Password tidak ditampilkan kembali demi keamanan.</p>
  <?php endif; ?>
</section>
