<?php
$config = require __DIR__ . '/config.php';

$ADMIN_PASS = "admin123";
$pass = $_GET['pass'] ?? '';
if ($pass !== $ADMIN_PASS) { http_response_code(403); die("403 - Yetkisiz"); }

$conn = sqlsrv_connect($config['server'], [
  "Database" => $config['database'],
  "Uid" => $config['user'],
  "PWD" => $config['password'],
  "CharacterSet" => $config['charset'] ?? 'UTF-8',
]);
if ($conn === false) die("<pre>".print_r(sqlsrv_errors(),true)."</pre>");

function h($s){
  if ($s instanceof DateTime) $s = $s->format('Y-m-d H:i:s');
  return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

// filtre
$q = trim($_GET['q'] ?? '');
$tarih = trim($_GET['tarih'] ?? ''); // YYYY-MM-DD

$where=[]; $params=[];
if ($q!=='') {
  $where[]="(fullName LIKE ? OR phone LIKE ?)";
  $like="%{$q}%";
  $params[]=$like; $params[]=$like;
}
if ($tarih!=='' && preg_match('/^\d{4}-\d{2}-\d{2}$/',$tarih)) {
  $where[]="CAST(reservationDate AS date)=?";
  $params[]=$tarih;
}
$whereSql = $where ? ("WHERE ".implode(" AND ",$where)) : "";

// sayfalama
$perPage=10;
$page=max(1,(int)($_GET['page'] ?? 1));
$offset=($page-1)*$perPage;

$sqlCount="SELECT COUNT(*) AS cnt FROM dbo.Reservations {$whereSql}";
$stCount=sqlsrv_query($conn,$sqlCount,$params);
if($stCount===false) die("<pre>".print_r(sqlsrv_errors(),true)."</pre>");
$total=(int)(sqlsrv_fetch_array($stCount,SQLSRV_FETCH_ASSOC)['cnt'] ?? 0);
$totalPages=max(1,(int)ceil($total/$perPage));

$sql="
SELECT id, fullName, phone, reservationDate, personCount,
       ISNULL(durum,'aktif') AS durum,
       olusturma_tarihi, iptal_tarihi
FROM dbo.Reservations
{$whereSql}
ORDER BY id DESC
OFFSET ? ROWS FETCH NEXT ? ROWS ONLY
";
$paramsList=array_merge($params, [$offset,$perPage]);
$stmt=sqlsrv_query($conn,$sql,$paramsList);
if($stmt===false) die("<pre>".print_r(sqlsrv_errors(),true)."</pre>");

$rows=[];
while($r=sqlsrv_fetch_array($stmt,SQLSRV_FETCH_ASSOC)) $rows[]=$r;

$exportQS = http_build_query(['pass'=>$pass,'q'=>$q,'tarih'=>$tarih]);
?>
<!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Admin Panel</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

<div class="topbar">
  <div class="container topbar-inner">
    <div class="topbar-left">📌 Admin Panel</div>
    <div class="topbar-right">
      <a href="index.php">Ana Sayfa</a>
      <span class="sep">•</span>
      <a href="admin.php?pass=<?=h($pass)?>">Yenile</a>
    </div>
  </div>
</div>

<div class="container admin-wrap">
  <div class="panel">
    <div class="admin-head">
      <div>
        <h2 style="margin:0;">Reservations</h2>
        <div class="muted">Toplam: <?=h($total)?> • Sayfa <?=h($page)?>/<?=h($totalPages)?></div>
      </div>
      <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a class="btn-mini" href="export_csv.php?<?=$exportQS?>">CSV / Excel İndir</a>
      </div>
    </div>

    <hr class="hr">

    <form method="get" class="filters">
      <input type="hidden" name="pass" value="<?=h($pass)?>">
      <div>
        <label class="muted">Ara (Ad Soyad / Telefon)</label>
        <input name="q" value="<?=h($q)?>" placeholder="Örn: Razan / 05...">
      </div>
      <div>
        <label class="muted">Tarih</label>
        <input type="date" name="tarih" value="<?=h($tarih)?>">
      </div>
      <div>
        <label class="muted">&nbsp;</label>
        <button class="btn-mini" type="submit">Filtrele</button>
      </div>
    </form>

    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Ad Soyad</th>
            <th>Telefon</th>
            <th>Tarih/Saat</th>
            <th>Kişi</th>
            <th>Durum</th>
            <th>İşlem</th>
          </tr>
        </thead>
        <tbody>
        <?php if(!$rows): ?>
          <tr><td colspan="7" class="muted">Kayıt yok.</td></tr>
        <?php else: ?>
          <?php foreach($rows as $r): ?>
            <?php
              $id=(int)$r['id'];
              $rd=$r['reservationDate'];
              $rdStr = ($rd instanceof DateTime) ? $rd->format('Y-m-d H:i') : (string)$rd;
              $durum = $r['durum'] ?? 'aktif';
            ?>
            <tr>
              <td><?=h($id)?></td>
              <td><strong><?=h($r['fullName'])?></strong></td>
              <td><?=h($r['phone'])?></td>
              <td><?=h($rdStr)?></td>
              <td><?=h($r['personCount'])?></td>
              <td>
                <?php if($durum==='iptal'): ?>
                  <span class="pill bad">İptal</span>
                <?php else: ?>
                  <span class="pill ok">Aktif</span>
                <?php endif; ?>
              </td>
              <td>
                <div class="actions">
                  <a class="btn-mini" href="edit.php?id=<?=h($id)?>&pass=<?=h($pass)?>">Düzenle</a>
                  <?php if($durum!=='iptal'): ?>
                    <a class="btn-mini btn-danger"
                       href="iptal.php?id=<?=h($id)?>&pass=<?=h($pass)?>"
                       onclick="return confirm('Bu rezervasyonu iptal etmek istiyor musun?');">İptal</a>
                  <?php else: ?>
                    <span class="muted">İptal edildi</span>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body>
</html>
