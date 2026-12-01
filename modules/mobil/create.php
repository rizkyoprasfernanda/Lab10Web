<?php
$errors = [];
$values = ['merk' => '', 'warna' => '', 'harga' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $values = [
        'merk' => ambilPost('merk'),
        'warna' => ambilPost('warna'),
        'harga' => ambilPost('harga'),
    ];

    if (!verifikasiCsrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Token keamanan tidak valid.';
    }
    if ($values['merk'] === '' || $values['warna'] === '') {
        $errors[] = 'Merk dan warna wajib diisi.';
    }
    if (!is_numeric($values['harga']) || (float) $values['harga'] < 0) {
        $errors[] = 'Harga harus berupa angka tidak negatif.';
    }

    if (!$errors) {
        $stmt = $db->prepare('INSERT INTO mobil (merk, warna, harga) VALUES (?, ?, ?)');
        $merk = $values['merk'];
        $warna = $values['warna'];
        $harga = (float) $values['harga'];
        $stmt->bind_param('ssd', $merk, $warna, $harga);

        if ($stmt->execute()) {
            setFlash('success', 'Data mobil berhasil ditambahkan.');
            alihkan('mobil/index');
        }

        $errors[] = 'Data mobil gagal disimpan.';
    }
}

$form = new Form(urlRute('mobil/create'), 'Simpan Mobil');
$form->addField('csrf_token', '', 'hidden', [], ['value' => csrfToken()]);
$form->addField('merk', 'Merk Mobil', 'text', [], ['required' => true, 'maxlength' => 100]);
$form->addField('warna', 'Warna', 'text', [], ['required' => true, 'maxlength' => 50]);
$form->addField('harga', 'Harga', 'number', [], ['min' => '0', 'step' => '0.01', 'required' => true]);
?>
<section class="content">
    <h2>Tambah Mobil</h2>

    <?php foreach ($errors as $error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endforeach; ?>

    <?php $form->displayForm($values, ['method' => 'POST']); ?>

    <p><a href="<?= e(urlRute('mobil/index')) ?>">Kembali ke data mobil</a></p>
</section>
<style>
    /* Form Mobil */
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