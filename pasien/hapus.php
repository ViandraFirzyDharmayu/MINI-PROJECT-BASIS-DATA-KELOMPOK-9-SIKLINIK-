<?php
session_start();
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../config/app.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}
$id = (int)($_POST['id_pasien'] ?? 0);
if ($id <= 0) {
    flash('error', 'ID pasien tidak valid.');
    redirect('index.php');
}
try {
    $stmt = $pdo->prepare("DELETE FROM pasien WHERE id_pasien = :id");
    $stmt->execute(['id' => $id]);
    flash('success', 'Data pasien berhasil dihapus.');
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        flash('error', 'Pasien tidak dapat dihapus karena sudah memiliki riwayat kunjungan. Data kunjungan harus tetap tersimpan.');
    } else {
        flash('error', 'Data pasien gagal dihapus. Silakan periksa kembali.');
    }
}
redirect('index.php');
