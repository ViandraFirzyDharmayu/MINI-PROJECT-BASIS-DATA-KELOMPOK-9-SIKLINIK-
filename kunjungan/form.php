<?php
session_start();require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../config/app.php';
$cari=trim($_GET['cari']??'');
$ps=$pdo->prepare("SELECT id_pasien,nama FROM pasien WHERE nama LIKE :q OR CAST(id_pasien AS CHAR)=:id ORDER BY nama LIMIT 50");$ps->execute(['q'=>"%$cari%",'id'=>ltrim($cari,'#0')]);$patients=$ps->fetchAll();$doctors=$pdo->query("SELECT id_dokter,nama_dokter,spesialis FROM dokter ORDER BY nama_dokter")->fetchAll();
$data=['id_pasien'=>'','id_dokter'=>'','tgl_kunjungan'=>tanggalAcuan(),'diagnosa'=>'','biaya'=>''];$errors=[];
if($_SERVER['REQUEST_METHOD']==='POST'){$data=['id_pasien'=>(int)($_POST['id_pasien']??0),'id_dokter'=>(int)($_POST['id_dokter']??0),'tgl_kunjungan'=>$_POST['tgl_kunjungan']??'','diagnosa'=>trim($_POST['diagnosa']??''),'biaya'=>trim($_POST['biaya']??'')];
 if(!$data['id_pasien'])$errors[]='Pilih pasien terlebih dahulu.';if(!$data['id_dokter'])$errors[]='Pilih dokter terlebih dahulu.';if(!validDate($data['tgl_kunjungan'])||$data['tgl_kunjungan']>tanggalAcuan())$errors[]='Tanggal kunjungan tidak valid atau melewati tanggal acuan.';if($data['diagnosa']==='')$errors[]='Diagnosa wajib diisi.';if(!is_numeric($data['biaya'])||(float)$data['biaya']<=0)$errors[]='Biaya kunjungan harus lebih dari 0.';
 if(!$errors){try{/* Registrasi kunjungan: INSERT kunjungan */
 $pdo->beginTransaction();$s=$pdo->prepare("INSERT INTO kunjungan(id_pasien,id_dokter,tgl_kunjungan,diagnosa,biaya) VALUES(:p,:d,:t,:diag,:b)");$s->execute(['p'=>$data['id_pasien'],'d'=>$data['id_dokter'],'t'=>$data['tgl_kunjungan'],'diag'=>$data['diagnosa'],'b'=>$data['biaya']]);$newId=(int)$pdo->lastInsertId();$pdo->commit();flash('success','Kunjungan berhasil dicatat.');redirect('bukti.php?id='.$newId);}catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$errors[]='Kunjungan gagal disimpan. Periksa kembali pasien dan dokter yang dipilih.';}}
}
$pageTitle='Registrasi Kunjungan';$active='kunjungan';$base='../';require __DIR__.'/../includes/header.php';
?>
<div class="welcome-row"><div><h2>Registrasi kunjungan baru</h2><p>Catat pasien, dokter pemeriksa, diagnosa, dan biaya pemeriksaan.</p></div><a class="btn btn-light" href="index.php">← Kembali</a></div>
<div class="panel form-card"><?php if(!$patients||!$doctors):?><div class="alert error">Tambahkan minimal satu pasien dan satu dokter sebelum membuat kunjungan.</div><?php endif;?><?php if($errors):?><div class="alert error"><?=e(implode(' ',$errors))?></div><?php endif;?>
<form method="get" class="search-form" style="margin-bottom:18px"><input class="field" name="cari" value="<?=e($cari)?>" placeholder="Cari pasien berdasarkan ID atau nama..."><button class="btn btn-light">Cari pasien</button><a class="btn btn-outline" href="../pasien/form.php?next=kunjungan">＋ Pasien baru</a></form>
<?php if($cari!==''&&!$patients):?><div class="alert error">Pasien "<?=e($cari)?>" belum terdaftar. Gunakan tombol “Pasien baru” untuk mendaftarkannya.</div><?php endif;?>
<form method="post"><div class="form-grid">
<div class="form-group"><label>Pasien *</label><select name="id_pasien" required><option value="">Pilih pasien</option><?php foreach($patients as $p):?><option value="<?=$p['id_pasien']?>" <?=$data['id_pasien']==$p['id_pasien']?'selected':''?>><?=e($p['nama'])?></option><?php endforeach;?></select></div>
<div class="form-group"><label>Dokter pemeriksa *</label><select name="id_dokter" required><option value="">Pilih dokter</option><?php foreach($doctors as $d):?><option value="<?=$d['id_dokter']?>" <?=$data['id_dokter']==$d['id_dokter']?'selected':''?>><?=e($d['nama_dokter'].' · '.$d['spesialis'])?></option><?php endforeach;?></select></div>
<div class="form-group"><label>Tanggal kunjungan *</label><input type="date" name="tgl_kunjungan" max="<?=e(tanggalAcuan())?>" required value="<?=e($data['tgl_kunjungan'])?>"><small class="form-hint">Tanggal acuan: <?=tanggalID(tanggalAcuan())?></small></div>
<div class="form-group"><label>Biaya pemeriksaan (Rp) *</label><input type="number" name="biaya" min="1" step="1" required value="<?=e($data['biaya'])?>" placeholder="Contoh: 150000"></div>
<div class="form-group full"><label>Diagnosa *</label><textarea name="diagnosa" required placeholder="Tuliskan hasil diagnosa pemeriksaan"><?=e($data['diagnosa'])?></textarea></div>
</div><div class="form-actions"><button class="btn" <?=$patients&&$doctors?'':'disabled'?>>Simpan & cetak bukti</button><a class="btn btn-outline" href="index.php">Batal</a></div></form></div>
<?php require __DIR__.'/../includes/footer.php';?>
