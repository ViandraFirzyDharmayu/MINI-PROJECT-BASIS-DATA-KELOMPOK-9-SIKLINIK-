<?php
session_start();
require_once __DIR__.'/config/database.php';
require_once __DIR__.'/config/app.php';
$monthDefault = substr(tanggalAcuan(),0,7);
$bulan = $_GET['bulan'] ?? $monthDefault;
if (!preg_match('/^\d{4}-(0[1-9]|1[0-2])$/',$bulan)) $bulan=$monthDefault;
$totalPasien=(int)$pdo->query("SELECT COUNT(*) FROM pasien")->fetchColumn();
$totalDokter=(int)$pdo->query("SELECT COUNT(*) FROM dokter")->fetchColumn();
/* Soal 4c (ringkasan): kunjungan & pendapatan bulan terpilih */
$stmt=$pdo->prepare("SELECT COUNT(*) total,COALESCE(SUM(biaya),0) pendapatan FROM kunjungan WHERE DATE_FORMAT(tgl_kunjungan,'%Y-%m')=:bulan");
$stmt->execute(['bulan'=>$bulan]);$summary=$stmt->fetch();
/* Soal 4c: kinerja dokter per bulan (COUNT, SUM, filter bulan) */
$stmt=$pdo->prepare("SELECT d.id_dokter,d.nama_dokter,d.spesialis,COUNT(k.id_kunjungan) kunjungan,COALESCE(SUM(k.biaya),0) pendapatan FROM dokter d INNER JOIN kunjungan k ON d.id_dokter=k.id_dokter WHERE DATE_FORMAT(k.tgl_kunjungan,'%Y-%m')=:bulan GROUP BY d.id_dokter,d.nama_dokter,d.spesialis ORDER BY kunjungan DESC,d.nama_dokter");
$stmt->execute(['bulan'=>$bulan]);$performance=$stmt->fetchAll();
/* Soal 4f: komposisi pasien per jenis kelamin (GROUP BY) */
$genders=$pdo->query("SELECT jenis_kelamin,COUNT(*) jumlah FROM pasien GROUP BY jenis_kelamin")->fetchAll();$male=0;$female=0;foreach($genders as $g){if($g['jenis_kelamin']==='L')$male=(int)$g['jumlah'];else $female=(int)$g['jumlah'];}
/* Soal 4g: 5 diagnosa terbanyak dari seluruh data kunjungan (ORDER BY, LIMIT) */
$diagnoses=$pdo->query("SELECT diagnosa,COUNT(*) jumlah FROM kunjungan GROUP BY diagnosa ORDER BY jumlah DESC,diagnosa LIMIT 5")->fetchAll();
/* Soal 4i: dokter yang belum pernah menangani pasien (LEFT JOIN ... IS NULL) */
$never=$pdo->query("SELECT d.nama_dokter,d.spesialis FROM dokter d LEFT JOIN kunjungan k ON d.id_dokter=k.id_dokter WHERE k.id_kunjungan IS NULL ORDER BY d.nama_dokter")->fetchAll();
$monthNames=[1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];[$yr,$mo]=explode('-',$bulan);$monthLabel=$monthNames[(int)$mo].' '.$yr;
$pageTitle='Dashboard';$active='dashboard';$base='';require __DIR__.'/includes/header.php';
?>
<div class="welcome-row"><div><h2>Selamat datang di SiKlinik 👋</h2><p>Pantau aktivitas dan performa klinik dalam satu tampilan.</p></div><form class="filter-form" method="get"><label for="bulan">Periode</label><input type="month" name="bulan" id="bulan" value="<?=e($bulan)?>"><button class="btn">Terapkan</button></form></div>
<div class="stats-grid">
<div class="stat-card"><div class="stat-icon ic-blue">♙</div><div><div class="stat-label">Pasien terdaftar</div><div class="stat-value"><?=number_format($totalPasien)?></div><div class="stat-foot">Seluruh data pasien</div></div></div>
<div class="stat-card"><div class="stat-icon ic-violet">✚</div><div><div class="stat-label">Dokter aktif terdaftar</div><div class="stat-value"><?=number_format($totalDokter)?></div><div class="stat-foot">Seluruh data dokter</div></div></div>
<div class="stat-card"><div class="stat-icon ic-orange">▤</div><div><div class="stat-label">Kunjungan · <?=e($monthLabel)?></div><div class="stat-value"><?=number_format($summary['total'])?></div><div class="stat-foot">Total kunjungan bulanan</div></div></div>
<div class="stat-card"><div class="stat-icon ic-green">Rp</div><div><div class="stat-label">Pendapatan · <?=e($monthLabel)?></div><div class="stat-value"><?=rupiah($summary['pendapatan'])?></div><div class="stat-foot">Akumulasi biaya kunjungan</div></div></div>
</div>
<div class="dashboard-grid">
<section class="panel span-2"><div class="panel-head"><div><h3>Kinerja dokter</h3><p>Jumlah kunjungan dan pendapatan · <?=e($monthLabel)?></p></div></div><div class="table-wrap"><table><thead><tr><th>DOKTER</th><th>SPESIALIS</th><th>KUNJUNGAN</th><th>PENDAPATAN</th></tr></thead><tbody><?php foreach($performance as $d):?><tr><td><div class="doctor-cell"><span class="mini-avatar"><?=e(strtoupper(substr($d['nama_dokter'],0,1)))?></span><b><?=e($d['nama_dokter'])?></b></div></td><td><?=e($d['spesialis'])?></td><td><span class="badge"><?=number_format($d['kunjungan'])?> kunjungan</span></td><td><b><?=rupiah($d['pendapatan'])?></b></td></tr><?php endforeach;?><?php if(!$performance):?><tr><td colspan="4" class="no-data">Belum ada kunjungan pada periode ini.</td></tr><?php endif;?></tbody></table></div></section>
<section class="panel"><div class="panel-head"><div><h3>Komposisi pasien</h3><p>Berdasarkan jenis kelamin</p></div></div><div class="gender-wrap"><div class="gender-card male"><span>Laki-laki</span><b><?=$male?></b></div><div class="gender-card female"><span>Perempuan</span><b><?=$female?></b></div></div><div class="gender-bar"><span class="m" style="width:<?=($male+$female)?round($male/($male+$female)*100,1):0?>%"></span><span class="f" style="width:<?=($male+$female)?round($female/($male+$female)*100,1):0?>%"></span></div><div class="legend"><span><i style="background:#5a94ee"></i>Laki-laki</span><span><i style="background:#d985bd"></i>Perempuan</span></div></section>
<section class="panel"><div class="panel-head"><div><h3>Diagnosa teratas</h3><p>Lima diagnosa paling sering · seluruh data</p></div></div><?php if($diagnoses):?><div style="position:relative;height:210px;margin-bottom:12px"><canvas id="chartDiagnosa" aria-label="Grafik lima diagnosa terbanyak"></canvas></div><div class="diagnosis-list"><?php foreach($diagnoses as $i=>$d):?><div class="diagnosis-row"><span class="rank"><?=$i+1?></span><span><?=e($d['diagnosa'])?></span><strong><?=$d['jumlah']?>x</strong></div><?php endforeach;?></div><?php else:?><div class="empty">Belum ada data pada periode ini.</div><?php endif;?></section>
<section class="panel"><div class="panel-head"><div><h3>Dokter belum menangani pasien</h3><p>Belum memiliki riwayat kunjungan</p></div></div><?php if($never):foreach($never as $d):?><div class="doctor-empty"><span class="mini-avatar"><?=e(strtoupper(substr($d['nama_dokter'],0,1)))?></span><div><b><?=e($d['nama_dokter'])?></b><small><?=e($d['spesialis'])?></small></div><span class="pill-warn">0 kunjungan</span></div><?php endforeach;else:?><div class="empty">Semua dokter sudah memiliki riwayat kunjungan.</div><?php endif;?></section>
</div>
<script>
(function(){var c=document.getElementById('chartDiagnosa');if(!c||typeof Chart==='undefined')return;
new Chart(c,{type:'bar',data:{labels:<?=json_encode(array_column($diagnoses,'diagnosa'),JSON_UNESCAPED_UNICODE)?>,datasets:[{label:'Jumlah kunjungan',data:<?=json_encode(array_map('intval',array_column($diagnoses,'jumlah')))?>,backgroundColor:'#d9578a',borderRadius:4}]},
options:{indexAxis:'y',maintainAspectRatio:false,plugins:{legend:{display:false}},scales:{x:{beginAtZero:true,ticks:{precision:0}}}}});})();
</script>
<?php require __DIR__.'/includes/footer.php';?>
