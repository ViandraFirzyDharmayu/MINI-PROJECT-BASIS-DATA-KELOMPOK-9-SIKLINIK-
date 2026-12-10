<?php
session_start();require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../config/app.php';
$q=trim($_GET['q']??'');$filter=$_GET['filter']??'';$page=max(1,(int)($_GET['page']??1));$perPage=10;$offset=($page-1)*$perPage;
$where="WHERE (nama LIKE :q_nama OR alamat LIKE :q_alamat)";$params=['q_nama'=>"%$q%",'q_alamat'=>"%$q%"];
/* Soal 4d: filter lansia (> 60 tahun) dengan TIMESTAMPDIFF terhadap tanggal acuan */
if($filter==='lansia'){$where.=" AND TIMESTAMPDIFF(YEAR,tgl_lahir,:acuan_filter)>60";$params['acuan_filter']=tanggalAcuan();}
$st=$pdo->prepare("SELECT COUNT(*) FROM pasien $where");$st->execute($params);$total=(int)$st->fetchColumn();$pages=max(1,(int)ceil($total/$perPage));
/* Soal 4d: kolom usia dihitung dari tgl_lahir */
$sql="SELECT id_pasien,nama,tgl_lahir,jenis_kelamin,alamat,TIMESTAMPDIFF(YEAR,tgl_lahir,:acuan) usia FROM pasien $where ORDER BY nama LIMIT $perPage OFFSET $offset";$st=$pdo->prepare($sql);$st->execute(array_merge(['acuan'=>tanggalAcuan()],$params));$rows=$st->fetchAll();
$pageTitle='Data Pasien';$active='pasien';$base='../';require __DIR__.'/../includes/header.php';
?>
<div class="welcome-row"><div><h2>Kelola data pasien</h2><p>Data identitas pasien dan informasi usia dihitung otomatis dari tanggal lahir.</p></div><a class="btn" href="form.php">＋ Tambah pasien</a></div>
<div class="panel"><div class="toolbar"><div><b>Daftar pasien</b><div class="muted" style="font-size:11px;margin-top:4px"><?=$total?> pasien ditemukan</div></div><form class="search-form" method="get"><input class="field" name="q" value="<?=e($q)?>" placeholder="Cari nama atau alamat..."><select class="field" name="filter"><option value="">Semua pasien</option><option value="lansia" <?=($filter==='lansia'?'selected':'')?>>Lansia (&gt;60)</option></select><button class="btn btn-light">Terapkan</button></form></div>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>NAMA PASIEN</th><th>TANGGAL LAHIR</th><th>JENIS KELAMIN</th><th>USIA</th><th>STATUS</th><th>AKSI</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td>#<?=str_pad($r['id_pasien'],3,'0',STR_PAD_LEFT)?></td><td><b><?=e($r['nama'])?></b></td><td><?=tanggalID($r['tgl_lahir'])?></td><td><?= $r['jenis_kelamin']==='L'?'Laki-laki':'Perempuan'?></td><td><?=$r['usia']?> tahun</td><td><?=$r['usia']>60?'<span class="badge orange">Lansia</span>':'<span class="badge green">Umum</span>'?></td><td><div class="actions"><a class="btn btn-light" href="detail.php?id=<?=$r['id_pasien']?>">Detail</a><a class="btn btn-outline" href="form.php?id=<?=$r['id_pasien']?>">Ubah</a><form method="post" action="hapus.php" onsubmit="return confirm('Hapus data pasien ini? Pasien dengan riwayat kunjungan tidak dapat dihapus.');"><input type="hidden" name="id_pasien" value="<?=$r['id_pasien']?>"><button class="btn btn-light" type="submit">Hapus</button></form></div></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="7" class="no-data">Data pasien tidak ditemukan.</td></tr><?php endif;?>
</tbody></table></div><div class="pagination"><span>Halaman <?=$page?> dari <?=$pages?></span><div><a class="<?=$page<=1?'disabled':''?>" href="?q=<?=urlencode($q)?>&filter=<?=urlencode($filter)?>&page=<?=$page-1?>">‹ Sebelumnya</a><a class="<?=$page>=$pages?'disabled':''?>" href="?q=<?=urlencode($q)?>&filter=<?=urlencode($filter)?>&page=<?=$page+1?>">Berikutnya ›</a></div></div></div>
<?php require __DIR__.'/../includes/footer.php';?>
