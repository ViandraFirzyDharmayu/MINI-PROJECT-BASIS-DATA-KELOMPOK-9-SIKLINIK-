<?php
session_start();
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../config/app.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.php');
}
$id = (int)($_POST['id_dokter'] ?? 0);
if ($id <= 0) {
    flash('error', 'ID dokter tidak valid.');
    redirect('index.php');
}
try {
    $s = $pdo->prepare("DELETE FROM dokter WHERE id_dokter = :id");
    $s->execute(['id' => $id]);
    flash('success', 'Data dokter berhasil dihapus.');
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        flash('error', 'Dokter tidak dapat dihapus karena sudah memiliki riwayat kunjungan.');
    } else {
        flash('error', 'Data dokter gagal dihapus.');
    }
}
redirect('index.php');
