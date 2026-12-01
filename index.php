<?php
require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/class/Database.php';
require_once __DIR__ . '/class/Form.php';

try {
    $db = new Database();
    $koneksi = $db->getConnection();
} catch (RuntimeException $e) {
    http_response_code(500);
    exit(e($e->getMessage()));
}

$routes = [
    'dashboard'          => __DIR__ . '/views/dashboard.php',
    'profil'             => __DIR__ . '/views/profil.php',
    'kontak'             => __DIR__ . '/views/kontak.php',
    'latihan/function'   => __DIR__ . '/modules/latihan/function.php',
    'barang/list'        => __DIR__ . '/modules/barang/list.php',
    'barang/add'         => __DIR__ . '/modules/barang/add.php',
    'barang/edit'        => __DIR__ . '/modules/barang/edit.php',
    'barang/delete'      => __DIR__ . '/modules/barang/delete.php',
    'mobil/index'        => __DIR__ . '/modules/mobil/index.php',
    'mobil/create'       => __DIR__ . '/modules/mobil/create.php',
    'mobil/edit'         => __DIR__ . '/modules/mobil/edit.php',
    'mobil/delete'       => __DIR__ . '/modules/mobil/delete.php',
    'mahasiswa/index'    => __DIR__ . '/modules/mahasiswa/index.php',
    'mahasiswa/create'   => __DIR__ . '/modules/mahasiswa/create.php',
    'mahasiswa/edit'     => __DIR__ . '/modules/mahasiswa/edit.php',
    'mahasiswa/delete'   => __DIR__ . '/modules/mahasiswa/delete.php',
    'oop/mobil'          => __DIR__ . '/modules/oop/mobil.php',
    'oop/mahasiswa'      => __DIR__ . '/modules/oop/mahasiswa.php',
    'form/demo'          => __DIR__ . '/modules/form/demo.php',
    'database/test'      => __DIR__ . '/modules/database/test.php',
];

$page = $_GET['page'] ?? null;
if (!is_string($page) || $page === '') {
    $pathInfo = $_SERVER['PATH_INFO'] ?? '';
    $page = trim((string) $pathInfo, '/') ?: 'dashboard';
}
$page = trim($page, '/');

if (!array_key_exists($page, $routes)) {
    http_response_code(404);
    $contentFile = __DIR__ . '/views/404.php';
} else {
    $contentFile = $routes[$page];
}

ob_start();
require $contentFile;
$konten = ob_get_clean();

require __DIR__ . '/template/header.php';
echo $konten;
require __DIR__ . '/template/footer.php';
