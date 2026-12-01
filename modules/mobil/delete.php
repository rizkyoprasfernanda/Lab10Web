<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifikasiCsrf($_POST['csrf_token'] ?? null)) {
    setFlash('error', 'Permintaan penghapusan tidak valid.');
    alihkan('mobil/index');
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: 0;
$stmt = $db->prepare('DELETE FROM mobil WHERE id_mobil = ?');
$stmt->bind_param('i', $id);
$berhasil = $stmt->execute() && $stmt->affected_rows > 0;

setFlash(
    $berhasil ? 'success' : 'error',
    $berhasil ? 'Data mobil berhasil dihapus.' : 'Data mobil tidak ditemukan atau gagal dihapus.'
);
alihkan('mobil/index');
