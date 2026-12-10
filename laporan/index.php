<?php
session_start();require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../config/app.php';
$year=(int)($_GET['tahun']??(int)substr(tanggalAcuan(),0,4));if($year<2000||$year>2100)$year=(int)substr(tanggalAcuan(),0,4);
/* Soal 4h: rata-rata biaya per spesialis */
$s=$pdo->prepare("SELECT d.spesialis,COUNT(k.id_kunjungan) jumlah_kunjungan,ROUND(AVG(k.biaya),2) rata_biaya,COALESCE(SUM(k.biaya),0) total_biaya FROM dokter d JOIN kunjungan k ON d.id_dokter=k.id_dokter WHERE YEAR(k.tgl_kunjungan)=:tahun GROUP BY d.spesialis ORDER BY rata_biaya DESC");$s->execute(['tahun'=>$year]);$specialtyReport=$s->fetchAll();
/* Soal 4j: pasien rutin lebih dari 3 kunjungan dalam setahun */
$s=$pdo->prepare("SELECT p.id_pasien,p.nama,COUNT(k.id_kunjungan) jumlah_kunjungan,SUM(k.biaya) total_biaya FROM pasien p JOIN kunjungan k ON p.id_pasien=k.id_pasien WHERE YEAR(k.tgl_kunjungan)=:tahun GROUP BY p.id_pasien,p.nama HAVING COUNT(k.id_kunjungan)>3 ORDER BY jumlah_kunjungan DESC");$s->execute(['tahun'=>$year]);$regularPatients=$s->fetchAll();
$pageTitle='Laporan Klinik';$active='laporan';$base='../';require __DIR__.'/../includes/header.php';
?>
<div class="welcome-row"><div><h2>Laporan dan analisis</h2><p>Ringkasan biaya layanan dan pola kunjungan pasien.</p></div><form class="filter-form"><label>Tahun laporan</label><select class="field" name="tahun" data-autosubmit><?php for($y=(int)substr(tanggalAcuan(),0,4);$y>=2020;$y--):?><option value="<?=$y?>" <?=$year===$y?'selected':''?>><?=$y?></option><?php endfor;?></select></form></div>
<div class="report-grid">
<section class="panel"><div class="panel-head"><div><h3>Rata-rata biaya per spesialis</h3><p>Agregasi biaya kunjungan berdasarkan spesialis</p></div></div>
<div class="table-wrap"><table><thead><tr><th>SPESIALIS</th><th>KUNJUNGAN</th><th>RATA-RATA BIAYA</th><th>TOTAL</th></tr></thead><tbody><?php foreach($specialtyReport as $r):?><tr><td><b><?=e($r['spesialis'])?></b></td><td><?=$r['jumlah_kunjungan']?></td><td><?=rupiah($r['rata_biaya'])?></td><td><?=rupiah($r['total_biaya'])?></td></tr><?php endforeach;?><?php if(!$specialtyReport):?><tr><td colspan="4" class="no-data">Belum ada data untuk tahun ini.</td></tr><?php endif;?></tbody></table></div></section>
<section class="panel"><div class="panel-head"><div><h3>Pasien rutin</h3><p>Lebih dari 3 kunjungan dalam satu tahun</p></div></div>
<div class="table-wrap"><table><thead><tr><th>PASIEN</th><th>KUNJUNGAN</th><th>TOTAL BIAYA</th></tr></thead><tbody><?php foreach($regularPatients as $r):?><tr><td><b><?=e($r['nama'])?></b></td><td><span class="badge green"><?=$r['jumlah_kunjungan']?> kali</span></td><td><?=rupiah($r['total_biaya'])?></td></tr><?php endforeach;?><?php if(!$regularPatients):?><tr><td colspan="3" class="no-data">Belum ada pasien dengan lebih dari 3 kunjungan.</td></tr><?php endif;?></tbody></table></div></section>
</div>
<?php require __DIR__.'/../includes/footer.php';?>
