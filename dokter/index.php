<?php
session_start();
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/../config/app.php';

$q = trim($_GET['q'] ?? '');
$sp = trim($_GET['spesialis'] ?? '');
$filter = $_GET['filter'] ?? '';
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;

$specialties = $pdo->query("SELECT DISTINCT spesialis FROM dokter ORDER BY spesialis")->fetchAll(PDO::FETCH_COLUMN);
/* Soal 4a: daftar dokter dengan filter spesialis (WHERE) */
$where = "WHERE (d.nama_dokter LIKE :q_nama OR d.spesialis LIKE :q_spesialis)";
$params = ['q_nama' => "%$q%", 'q_spesialis' => "%$q%"];
if ($sp !== '') {
    $where .= " AND d.spesialis = :sp";
    $params['sp'] = $sp;
}

/* Soal 4e: dokter yang menangani lebih dari 2 pasien berbeda. */
$having = $filter === 'lebih2' ? "HAVING COUNT(DISTINCT k.id_pasien) > 2" : "";
$countSql = "SELECT d.id_dokter
             FROM dokter d
             LEFT JOIN kunjungan k ON d.id_dokter = k.id_dokter
             $where
             GROUP BY d.id_dokter
             $having";
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$total = count($countStmt->fetchAll(PDO::FETCH_COLUMN));
$pages = max(1, (int)ceil($total / $limit));

$sql = "SELECT d.id_dokter, d.nama_dokter, d.spesialis,
               COUNT(DISTINCT k.id_pasien) jumlah_pasien,
               COUNT(k.id_kunjungan) jumlah_kunjungan
        FROM dokter d
        LEFT JOIN kunjungan k ON d.id_dokter = k.id_dokter
        $where
        GROUP BY d.id_dokter, d.nama_dokter, d.spesialis
        $having
        ORDER BY d.nama_dokter
        LIMIT $limit OFFSET $offset";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$pageTitle = 'Data Dokter';
$active = 'dokter';
$base = '../';
require __DIR__.'/../includes/header.php';
?>
<div class="welcome-row">
  <div><h2>Direktori dokter</h2><p>Kelola tenaga medis dan lihat jumlah pasien berbeda yang pernah ditangani.</p></div>
  <a class="btn" href="form.php">＋ Tambah dokter</a>
</div>
<div class="panel">
  <div class="toolbar">
    <div><b>Daftar dokter</b><div class="muted" style="font-size:11px;margin-top:4px"><?=$total?> dokter ditemukan</div></div>
    <form class="search-form" method="get">
      <input class="field" name="q" value="<?=e($q)?>" placeholder="Cari dokter...">
      <select class="field" name="spesialis">
        <option value="">Semua spesialis</option>
        <?php foreach ($specialties as $specialty): ?>
          <option value="<?=e($specialty)?>" <?=$sp === $specialty ? 'selected' : ''?>><?=e($specialty)?></option>
        <?php endforeach; ?>
      </select>
      <select class="field" name="filter">
        <option value="">Semua dokter</option>
        <option value="lebih2" <?=$filter === 'lebih2' ? 'selected' : ''?>>Menangani &gt;2 pasien</option>
      </select>
      <button class="btn btn-light">Terapkan</button>
    </form>
  </div>
  <div class="table-wrap"><table>
    <thead><tr><th>NAMA DOKTER</th><th>SPESIALIS</th><th>PASIEN BERBEDA</th><th>TOTAL KUNJUNGAN</th><th>STATUS</th><th>AKSI</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr>
        <td><b><?=e($r['nama_dokter'])?></b></td>
        <td><?=e($r['spesialis'])?></td>
        <td><?=number_format($r['jumlah_pasien'])?></td>
        <td><?=number_format($r['jumlah_kunjungan'])?></td>
        <td><?=$r['jumlah_kunjungan'] == 0 ? '<span class="badge orange">Belum aktif</span>' : '<span class="badge green">Pernah menangani</span>'?></td>
        <td><div class="actions">
          <a class="btn btn-outline" href="form.php?id=<?=$r['id_dokter']?>">Ubah</a>
          <form method="post" action="hapus.php" onsubmit="return confirm('Hapus dokter ini? Dokter yang memiliki riwayat kunjungan tidak dapat dihapus.');"><input type="hidden" name="id_dokter" value="<?=$r['id_dokter']?>"><button class="btn btn-light" type="submit">Hapus</button></form>
        </div></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="6" class="no-data">Dokter tidak ditemukan.</td></tr><?php endif; ?>
    </tbody>
  </table></div>
  <div class="pagination"><span>Halaman <?=$page?> dari <?=$pages?></span><div>
    <a class="<?=$page <= 1 ? 'disabled' : ''?>" href="?q=<?=urlencode($q)?>&spesialis=<?=urlencode($sp)?>&filter=<?=urlencode($filter)?>&page=<?=$page-1?>">‹ Sebelumnya</a>
    <a class="<?=$page >= $pages ? 'disabled' : ''?>" href="?q=<?=urlencode($q)?>&spesialis=<?=urlencode($sp)?>&filter=<?=urlencode($filter)?>&page=<?=$page+1?>">Berikutnya ›</a>
  </div></div>
</div>
<?php require __DIR__.'/../includes/footer.php'; ?>
