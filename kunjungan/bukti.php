<?php
session_start();require_once __DIR__.'/../config/database.php';require_once __DIR__.'/../config/app.php';
$id=(int)($_GET['id']??0);$s=$pdo->prepare("SELECT k.*,p.nama nama_pasien,p.alamat,p.jenis_kelamin,d.nama_dokter,d.spesialis FROM kunjungan k JOIN pasien p ON k.id_pasien=p.id_pasien JOIN dokter d ON k.id_dokter=d.id_dokter WHERE k.id_kunjungan=:id");$s->execute(['id'=>$id]);$v=$s->fetch();if(!$v){flash('error','Bukti kunjungan tidak ditemukan.');redirect('index.php');}
$pageTitle='Bukti Kunjungan';$active='kunjungan';$base='../';require __DIR__.'/../includes/header.php';
?>
<div class="welcome-row"><div><h2>Bukti kunjungan</h2><p>Catatan pemeriksaan berhasil disimpan.</p></div><div class="actions"><button class="btn" onclick="window.print()">Cetak bukti</button><a class="btn btn-light" href="index.php">Kembali</a></div></div>
<div class="panel" style="max-width:760px;margin:auto;padding:32px"><div style="text-align:center;border-bottom:1px dashed #dce3ed;padding-bottom:20px"><div class="brand-mark" style="margin:auto">✚</div><h2 style="font:800 21px Manrope;margin:12px 0 4px">SiKlinik</h2><p class="muted">Bukti Registrasi Kunjungan</p><b style="display:block;margin-top:15px">No. Kunjungan #<?=str_pad($v['id_kunjungan'],5,'0',STR_PAD_LEFT)?></b></div>
<div class="detail-grid" style="margin-top:22px"><div class="detail-box"><small>Tanggal</small><b><?=tanggalID($v['tgl_kunjungan'])?></b></div><div class="detail-box"><small>Nama pasien</small><b><?=e($v['nama_pasien'])?></b></div><div class="detail-box"><small>Dokter</small><b><?=e($v['nama_dokter'])?></b></div></div>
<div style="padding:20px 0;border-bottom:1px solid #edf1f6"><small class="muted">DIAGNOSA</small><p style="font-weight:700"><?=e($v['diagnosa'])?></p><small class="muted">Spesialis: <?=e($v['spesialis'])?></small></div>
<div style="display:flex;justify-content:space-between;padding:18px 0;font-size:13px"><b>Total biaya pemeriksaan</b><strong style="font:800 20px Manrope;color:#3679e8"><?=rupiah($v['biaya'])?></strong></div>
<p class="print-note" style="text-align:center">Terima kasih telah mempercayakan layanan kesehatan kepada SiKlinik.</p></div>
<style>@media print{.sidebar,.topbar,.page-footer,.welcome-row,.alert{display:none!important}.page-content{padding:0}.panel{box-shadow:none;border:0}}</style>
<?php require __DIR__.'/../includes/footer.php';?>
