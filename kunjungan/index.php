<?php
session_start();require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../config/app.php';
$q=trim($_GET['q']??'');$page=max(1,(int)($_GET['page']??1));$limit=10;$offset=($page-1)*$limit;
$where="WHERE p.nama LIKE :q_pasien OR d.nama_dokter LIKE :q_dokter OR k.diagnosa LIKE :q_diagnosa";$s=$pdo->prepare("SELECT COUNT(*) FROM kunjungan k JOIN pasien p ON k.id_pasien=p.id_pasien JOIN dokter d ON k.id_dokter=d.id_dokter $where");$s->execute(['q_pasien'=>"%$q%",'q_dokter'=>"%$q%",'q_diagnosa'=>"%$q%"]);$total=(int)$s->fetchColumn();$pages=max(1,(int)ceil($total/$limit));
$s=$pdo->prepare("SELECT k.*,p.nama nama_pasien,d.nama_dokter FROM kunjungan k JOIN pasien p ON k.id_pasien=p.id_pasien JOIN dokter d ON k.id_dokter=d.id_dokter $where ORDER BY k.tgl_kunjungan DESC,k.id_kunjungan DESC LIMIT $limit OFFSET $offset");$s->execute(['q_pasien'=>"%$q%",'q_dokter'=>"%$q%",'q_diagnosa'=>"%$q%"]);$rows=$s->fetchAll();
$pageTitle='Data Kunjungan';$active='kunjungan';$base='../';require __DIR__.'/../includes/header.php';
?>
<div class="welcome-row"><div><h2>Catatan kunjungan</h2><p>Riwayat pemeriksaan, diagnosa, dokter, dan biaya layanan klinik.</p></div><a class="btn" href="form.php">＋ Registrasi kunjungan</a></div>
<div class="panel"><div class="toolbar"><div><b>Riwayat kunjungan</b><div class="muted" style="font-size:11px;margin-top:4px"><?=$total?> catatan ditemukan</div></div><form class="search-form"><input class="field" name="q" value="<?=e($q)?>" placeholder="Cari pasien, dokter, diagnosa..."><button class="btn btn-light">Cari</button></form></div>
<div class="table-wrap"><table><thead><tr><th>TANGGAL</th><th>PASIEN</th><th>DOKTER</th><th>DIAGNOSA</th><th>BIAYA</th><th>AKSI</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><?=tanggalID($r['tgl_kunjungan'])?></td><td><b><?=e($r['nama_pasien'])?></b></td><td><?=e($r['nama_dokter'])?></td><td><?=e($r['diagnosa'])?></td><td><b><?=rupiah($r['biaya'])?></b></td><td><a class="btn btn-light" href="bukti.php?id=<?=$r['id_kunjungan']?>">Bukti</a><a class="btn btn-outline" href="edit.php?id=<?=$r['id_kunjungan']?>">Koreksi</a></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="6" class="no-data">Belum ada data kunjungan.</td></tr><?php endif;?></tbody></table></div>
<div class="pagination"><span>Halaman <?=$page?> dari <?=$pages?></span><div><a class="<?=$page<=1?'disabled':''?>" href="?q=<?=urlencode($q)?>&page=<?=$page-1?>">‹ Sebelumnya</a><a class="<?=$page>=$pages?'disabled':''?>" href="?q=<?=urlencode($q)?>&page=<?=$page+1?>">Berikutnya ›</a></div></div>
<p class="print-note" style="margin-top:15px">Catatan: kunjungan tidak dapat dihapus. Jika terdapat kesalahan, lakukan koreksi melalui prosedur pembaruan data.</p></div>
<?php require __DIR__.'/../includes/footer.php';?>
