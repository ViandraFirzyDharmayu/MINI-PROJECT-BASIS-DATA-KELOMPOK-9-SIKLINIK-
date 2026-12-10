<?php
session_start();require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../config/app.php';
$id=(int)($_GET['id']??0);$editing=$id>0;$data=['nama'=>'','tgl_lahir'=>'','jenis_kelamin'=>'L','alamat'=>''];$errors=[];
if($editing){$s=$pdo->prepare("SELECT * FROM pasien WHERE id_pasien=?");$s->execute([$id]);$found=$s->fetch();if(!$found){flash('error','Data pasien tidak ditemukan.');redirect('index.php');}$data=$found;}
if($_SERVER['REQUEST_METHOD']==='POST'){
 $data=['nama'=>trim($_POST['nama']??''),'tgl_lahir'=>$_POST['tgl_lahir']??'','jenis_kelamin'=>$_POST['jenis_kelamin']??'','alamat'=>trim($_POST['alamat']??'')];
 if($data['nama']==='')$errors[]='Nama pasien wajib diisi.';
 if(!validDate($data['tgl_lahir'])||$data['tgl_lahir']>tanggalAcuan())$errors[]='Tanggal lahir tidak valid atau melebihi tanggal acuan.';
 if(!in_array($data['jenis_kelamin'],['L','P'],true))$errors[]='Pilih jenis kelamin yang benar.';
 if(!$errors){if($editing){$s=$pdo->prepare("UPDATE pasien SET nama=:nama,tgl_lahir=:tgl,jenis_kelamin=:jk,alamat=:alamat WHERE id_pasien=:id");$s->execute(['nama'=>$data['nama'],'tgl'=>$data['tgl_lahir'],'jk'=>$data['jenis_kelamin'],'alamat'=>$data['alamat'],'id'=>$id]);}else{$s=$pdo->prepare("INSERT INTO pasien(nama,tgl_lahir,jenis_kelamin,alamat) VALUES(:nama,:tgl,:jk,:alamat)");$s->execute(['nama'=>$data['nama'],'tgl'=>$data['tgl_lahir'],'jk'=>$data['jenis_kelamin'],'alamat'=>$data['alamat']]);}$newId=(int)$pdo->lastInsertId();flash('success',$editing?'Data pasien berhasil diperbarui.':'Pasien baru berhasil ditambahkan.');if(!$editing&&($_GET['next']??'')==='kunjungan')redirect('../kunjungan/form.php?cari='.$newId);redirect('index.php');}
}
$pageTitle=$editing?'Ubah Pasien':'Tambah Pasien';$active='pasien';$base='../';require __DIR__.'/../includes/header.php';
?>
<div class="welcome-row"><div><h2><?=$editing?'Perbarui informasi pasien':'Registrasi pasien baru'?></h2><p>Lengkapi informasi identitas pasien dengan benar.</p></div><a class="btn btn-light" href="index.php">← Kembali</a></div>
<div class="panel form-card"><?php if($errors):?><div class="alert error"><?=e(implode(' ',$errors))?></div><?php endif;?>
<form method="post"><div class="form-grid">
<div class="form-group full"><label>Nama lengkap pasien *</label><input name="nama" required maxlength="100" value="<?=e($data['nama'])?>" placeholder="Contoh: Andi Pratama"></div>
<div class="form-group"><label>Tanggal lahir *</label><input type="date" name="tgl_lahir" required max="<?=e(tanggalAcuan())?>" value="<?=e($data['tgl_lahir'])?>"><small class="form-hint">Tanggal acuan sistem: <?=tanggalID(tanggalAcuan())?></small></div>
<div class="form-group"><label>Jenis kelamin *</label><select name="jenis_kelamin" required><option value="L" <?=$data['jenis_kelamin']==='L'?'selected':''?>>Laki-laki</option><option value="P" <?=$data['jenis_kelamin']==='P'?'selected':''?>>Perempuan</option></select></div>
<div class="form-group full"><label>Alamat</label><textarea name="alamat" placeholder="Masukkan alamat pasien"><?=e($data['alamat'])?></textarea></div>
</div><div class="form-actions"><button class="btn">Simpan pasien</button><a class="btn btn-outline" href="index.php">Batal</a></div></form></div>
<?php require __DIR__.'/../includes/footer.php';?>
