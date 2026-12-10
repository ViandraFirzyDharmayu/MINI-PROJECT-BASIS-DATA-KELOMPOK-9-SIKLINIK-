<?php
session_start();require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../config/app.php';
$id=(int)($_GET['id']??0);
/* Soal 4d: usia dihitung dari tgl_lahir terhadap tanggal acuan */
$s=$pdo->prepare("SELECT *,TIMESTAMPDIFF(YEAR,tgl_lahir,:acuan) usia FROM pasien WHERE id_pasien=:id");$s->execute(['acuan'=>tanggalAcuan(),'id'=>$id]);$p=$s->fetch();if(!$p){flash('error','Pasien tidak ditemukan.');redirect('index.php');}
/* Soal 4b: timeline kunjungan pasien, terbaru lebih dahulu */
$s=$pdo->prepare("SELECT k.*,d.nama_dokter,d.spesialis FROM kunjungan k INNER JOIN dokter d ON k.id_dokter=d.id_dokter WHERE k.id_pasien=:id ORDER BY k.tgl_kunjungan DESC,k.id_kunjungan DESC");$s->execute(['id'=>$id]);$visits=$s->fetchAll();
$tahun=(int)substr(tanggalAcuan(),0,4);
/* Soal 4j: ringkasan kunjungan tahun acuan; pasien rutin bila lebih dari 3 kunjungan (HAVING pada laporan) */
$s=$pdo->prepare("SELECT COUNT(id_kunjungan) jumlah,COALESCE(SUM(biaya),0) total FROM kunjungan WHERE id_pasien=:id AND YEAR(tgl_kunjungan)=:tahun");$s->execute(['id'=>$id,'tahun'=>$tahun]);$ringkas=$s->fetch();$rutin=(int)$ringkas['jumlah']>3;
$pageTitle='Profil Pasien';$active='pasien';$base='../';require __DIR__.'/../includes/header.php';
?>
<div class="welcome-row"><div><h2>Profil pasien</h2><p>Informasi identitas dan riwayat kunjungan pasien.</p></div><a class="btn btn-light" href="index.php">← Daftar pasien</a></div>
<div class="panel"><div class="panel-head"><div><h3><?=e($p['nama'])?></h3><p>Pasien #<?=str_pad($p['id_pasien'],3,'0',STR_PAD_LEFT)?></p><div class="actions" style="margin-top:8px;gap:6px;flex-wrap:wrap"><span class="badge"><?=(int)$ringkas['jumlah']?> kunjungan (<?=$tahun?>)</span><span class="badge green">Total <?=rupiah($ringkas['total'])?></span><?php if($rutin):?><span class="badge orange">Pasien rutin</span><?php endif;?></div></div><a class="btn btn-outline" href="form.php?id=<?=$id?>">Ubah data</a></div>
<div class="detail-grid"><div class="detail-box"><small>Jenis kelamin</small><b><?=$p['jenis_kelamin']==='L'?'Laki-laki':'Perempuan'?></b></div><div class="detail-box"><small>Tanggal lahir / Usia</small><b><?=tanggalID($p['tgl_lahir'])?> · <?=$p['usia']?> tahun</b></div><div class="detail-box"><small>Alamat</small><b><?=e($p['alamat']?:'-')?></b></div></div>
<div class="panel-head" style="margin-top:25px"><div><h3>Linimasa riwayat kunjungan</h3><p><?=count($visits)?> kunjungan tercatat · terbaru di atas</p></div></div>
<?php if($visits):?><div class="timeline"><?php foreach($visits as $v):?><div class="timeline-item"><b><?=tanggalID($v['tgl_kunjungan'])?> · <?=e($v['nama_dokter'])?></b><p><?=e($v['diagnosa'])?></p><p><?=e($v['spesialis'])?> · <?=rupiah($v['biaya'])?></p></div><?php endforeach;?></div><?php else:?><div class="empty">Belum ada riwayat kunjungan untuk pasien ini.</div><?php endif;?>
</div><?php require __DIR__.'/../includes/footer.php';?>
