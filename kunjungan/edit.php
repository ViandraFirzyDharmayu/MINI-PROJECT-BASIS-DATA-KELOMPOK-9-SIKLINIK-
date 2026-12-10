<?php
session_start();
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../config/app.php';

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    flash('error', 'ID kunjungan tidak valid.');
    redirect('index.php');
}
$stmt = $pdo->prepare("SELECT * FROM kunjungan WHERE id_kunjungan = :id");
$stmt->execute(['id' => $id]);
$data = $stmt->fetch();
if (!$data) {
    flash('error', 'Data kunjungan tidak ditemukan.');
    redirect('index.php');
}
$patients = $pdo->query("SELECT id_pasien, nama FROM pasien ORDER BY nama")->fetchAll();
$doctors = $pdo->query("SELECT id_dokter, nama_dokter, spesialis FROM dokter ORDER BY nama_dokter")->fetchAll();
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newData = [
        'id_pasien' => (int)($_POST['id_pasien'] ?? 0),
        'id_dokter' => (int)($_POST['id_dokter'] ?? 0),
        'tgl_kunjungan' => $_POST['tgl_kunjungan'] ?? '',
        'diagnosa' => trim($_POST['diagnosa'] ?? ''),
        'biaya' => trim($_POST['biaya'] ?? '')
    ];
    if ($newData['id_pasien'] <= 0) $errors[] = 'Pilih pasien.';
    if ($newData['id_dokter'] <= 0) $errors[] = 'Pilih dokter.';
    if (!validDate($newData['tgl_kunjungan']) || $newData['tgl_kunjungan'] > tanggalAcuan()) $errors[] = 'Tanggal kunjungan tidak valid atau melewati tanggal acuan.';
    if ($newData['diagnosa'] === '') $errors[] = 'Diagnosa wajib diisi.';
    if (!is_numeric($newData['biaya']) || (float)$newData['biaya'] <= 0) $errors[] = 'Biaya harus lebih dari 0.';

    if (!$errors) {
        try {
            $pdo->beginTransaction();
            $beforeStmt = $pdo->prepare("SELECT id_pasien, id_dokter, tgl_kunjungan, diagnosa, biaya FROM kunjungan WHERE id_kunjungan = :id FOR UPDATE");
            $beforeStmt->execute(['id' => $id]);
            $before = $beforeStmt->fetch();
            if (!$before) throw new RuntimeException('Data kunjungan tidak ditemukan.');

            $logStmt = $pdo->prepare("INSERT INTO log_koreksi_kunjungan
                (id_kunjungan, data_sebelum, data_sesudah, waktu_koreksi)
                VALUES (:id, :sebelum, :sesudah, NOW())");
            $logStmt->execute([
                'id' => $id,
                'sebelum' => json_encode($before, JSON_UNESCAPED_UNICODE),
                'sesudah' => json_encode($newData, JSON_UNESCAPED_UNICODE)
            ]);

            $update = $pdo->prepare("UPDATE kunjungan SET id_pasien=:p, id_dokter=:d, tgl_kunjungan=:t, diagnosa=:diag, biaya=:b WHERE id_kunjungan=:id");
            $update->execute([
                'p' => $newData['id_pasien'],
                'd' => $newData['id_dokter'],
                't' => $newData['tgl_kunjungan'],
                'diag' => $newData['diagnosa'],
                'b' => $newData['biaya'],
                'id' => $id
            ]);
            $pdo->commit();
            flash('success', 'Koreksi kunjungan berhasil disimpan dan tercatat pada log koreksi.');
            redirect('index.php');
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $errors[] = 'Koreksi gagal disimpan. Periksa kembali pasien, dokter, dan tabel log koreksi.';
        }
    }
    $data = array_merge($data, $newData);
}

$pageTitle = 'Koreksi Kunjungan';
$active = 'kunjungan';
$base = '../';
require __DIR__.'/../includes/header.php';
?>
<div class="welcome-row"><div><h2>Koreksi data kunjungan</h2><p>Riwayat kunjungan tidak dihapus. Setiap perubahan disimpan dalam log koreksi.</p></div><a class="btn btn-light" href="index.php">← Kembali</a></div>
<div class="panel form-card">
  <?php if ($errors): ?><div class="alert error"><?=e(implode(' ', $errors))?></div><?php endif; ?>
  <form method="post"><div class="form-grid">
    <div class="form-group"><label>Pasien *</label><select name="id_pasien" required><option value="">Pilih pasien</option><?php foreach ($patients as $patient): ?><option value="<?=$patient['id_pasien']?>" <?=$data['id_pasien'] == $patient['id_pasien'] ? 'selected' : ''?>><?=e($patient['nama'])?></option><?php endforeach; ?></select></div>
    <div class="form-group"><label>Dokter *</label><select name="id_dokter" required><option value="">Pilih dokter</option><?php foreach ($doctors as $doctor): ?><option value="<?=$doctor['id_dokter']?>" <?=$data['id_dokter'] == $doctor['id_dokter'] ? 'selected' : ''?>><?=e($doctor['nama_dokter'].' · '.$doctor['spesialis'])?></option><?php endforeach; ?></select></div>
    <div class="form-group"><label>Tanggal kunjungan *</label><input type="date" name="tgl_kunjungan" max="<?=e(tanggalAcuan())?>" required value="<?=e($data['tgl_kunjungan'])?>"></div>
    <div class="form-group"><label>Biaya (Rp) *</label><input type="number" name="biaya" min="1" step="1" required value="<?=e(is_numeric($data['biaya'])?(string)(int)round((float)$data['biaya']):'')?>"></div>
    <div class="form-group full"><label>Diagnosa *</label><textarea name="diagnosa" required><?=e($data['diagnosa'])?></textarea></div>
  </div><div class="form-actions"><button class="btn">Simpan koreksi</button><a class="btn btn-outline" href="index.php">Batal</a></div></form>
</div>
<?php require __DIR__.'/../includes/footer.php'; ?>
