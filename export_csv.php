<?php
$config = require __DIR__ . '/config.php';

/**
 * Admin şifresi (admin.php / edit.php / iptal.php ile AYNI olmalı)
 */
$ADMIN_PASS = "admin123";

$pass = $_GET['pass'] ?? '';
if ($pass !== $ADMIN_PASS) { http_response_code(403); die("403 - Yetkisiz"); }

$conn = sqlsrv_connect($config['server'], [
  "Database" => $config['database'],
  "Uid" => $config['user'],
  "PWD" => $config['password'],
  "CharacterSet" => $config['charset'] ?? 'UTF-8'
]);
if ($conn === false) die("<pre>".print_r(sqlsrv_errors(), true)."</pre>");

$q     = trim($_GET['q'] ?? '');
$sube  = trim($_GET['sube'] ?? '');
$tarih = trim($_GET['tarih'] ?? ''); // YYYY-MM-DD

$where = [];
$params = [];

if ($q !== '') {
  $where[] = "(ad LIKE ? OR soyad LIKE ? OR telefon LIKE ? OR email LIKE ?)";
  $like = "%{$q}%";
  array_push($params, $like, $like, $like, $like);
}
if ($sube !== '') { $where[]="sube=?"; $params[]=$sube; }
if ($tarih !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $tarih)) { $where[]="tarih=?"; $params[]=$tarih; }

$whereSql = $where ? ("WHERE ".implode(" AND ", $where)) : "";

$sql = "SELECT id, ad, soyad, telefon, email, sube, kisi_sayisi, tarih, saat, notlar, durum, olusturma_tarihi, iptal_tarihi
        FROM dbo.Reservations
        {$whereSql}
        ORDER BY id DESC";

$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt === false) die("<pre>".print_r(sqlsrv_errors(), true)."</pre>");

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="Reservations.csv"');

$out = fopen('php://output', 'w');
fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF)); // Excel için UTF-8 BOM

fputcsv($out, ["id","ad","soyad","telefon","email","sube","kisi_sayisi","tarih","saat","notlar","durum","olusturma_tarihi","iptal_tarihi"]);

while ($r = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
  // tarih date ise DateTime gelebilir
  if (($r['tarih'] ?? null) instanceof DateTime) $r['tarih'] = $r['tarih']->format('Y-m-d');

  $ot = $r['olusturma_tarihi'] ?? null;
  $it = $r['iptal_tarihi'] ?? null;
  $otStr = ($ot instanceof DateTime) ? $ot->format('Y-m-d H:i:s') : ($ot ?? '');
  $itStr = ($it instanceof DateTime) ? $it->format('Y-m-d H:i:s') : ($it ?? '');

  fputcsv($out, [
    $r['id'] ?? '',
    $r['ad'] ?? '',
    $r['soyad'] ?? '',
    $r['telefon'] ?? '',
    $r['email'] ?? '',
    $r['sube'] ?? '',
    $r['kisi_sayisi'] ?? '',
    $r['tarih'] ?? '',
    $r['saat'] ?? '',
    $r['notlar'] ?? '',
    $r['durum'] ?? '',
    $otStr,
    $itStr
  ]);
}
fclose($out);
exit;
