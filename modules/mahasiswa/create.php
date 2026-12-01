<?php
$errors = [];
$values = ['nim' => '', 'nama' => '', 'program_studi' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values = [
        'nim' => ambilPost('nim'),
        'nama' => ambilPost('nama'),
        'program_studi' => ambilPost('program_studi'),
    ];

    if (!verifikasiCsrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Token keamanan tidak valid.';
    }
    if (in_array('', $values, true)) {
        $errors[] = 'NIM, nama, dan program studi wajib diisi.';
    }

    if (!$errors) {
        $stmt = $db->prepare('INSERT INTO mahasiswa (nim, nama, program_studi) VALUES (?, ?, ?)');
        $nim = $values['nim'];
        $nama = $values['nama'];
        $prodi = $values['program_studi'];
        $stmt->bind_param('sss', $nim, $nama, $prodi);

        if ($stmt->execute()) {
            setFlash('success', 'Data mahasiswa berhasil ditambahkan.');
            alihkan('mahasiswa/index');
        }

        $errors[] = $stmt->errno === 1062
            ? 'NIM sudah terdaftar.'
            : 'Data mahasiswa gagal disimpan.';
    }
}

$form = new Form(urlRute('mahasiswa/create'), 'Simpan Mahasiswa');
$form->addField('csrf_token', '', 'hidden', [], ['value' => csrfToken()]);
$form->addField('nim', 'NIM', 'text', [], ['required' => true, 'maxlength' => 20]);
$form->addField('nama', 'Nama Lengkap', 'text', [], ['required' => true, 'maxlength' => 100]);
$form->addField('program_studi', 'Program Studi', 'text', [], ['required' => true, 'maxlength' => 100]);
?>
<section class="content">
    <h2>Tambah Mahasiswa</h2>

    <?php foreach ($errors as $error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endforeach; ?>

    <?php $form->displayForm($values, ['method' => 'POST']); ?>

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

    .content>p a {
        color: #696cff;
        text-decoration: none;
    }
</style>