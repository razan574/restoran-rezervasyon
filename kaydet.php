<?php
$config = require __DIR__ . '/config.php';

$conn = sqlsrv_connect($config['server'], [
  "Database" => $config['database'],
  "Uid" => $config['user'],
  "PWD" => $config['password'],
  "CharacterSet" => $config['charset'] ?? 'UTF-8'
]);

if ($conn === false) {
  die("<h3>DB bağlantısı kurulamadı</h3><pre>" . print_r(sqlsrv_errors(), true) . "</pre>");
}

function clean($s){ return trim($s ?? ""); }
function sql_fail($title){
  die("<h3>{$title}</h3><pre>" . print_r(sqlsrv_errors(), true) . "</pre>");
}

$ad          = clean($_POST["ad"] ?? "");
$soyad       = clean($_POST["soyad"] ?? "");
$telefon     = preg_replace('/\D/', '', clean($_POST["telefon"] ?? ""));
$email       = clean($_POST["email"] ?? "");
$sube        = clean($_POST["sube"] ?? "");
$kisi_sayisi = (int)clean($_POST["kisi_sayisi"] ?? "0");
$tarih       = clean($_POST["tarih"] ?? ""); // YYYY-MM-DD
$saat        = clean($_POST["saat"] ?? "");  // HH:MM
$notlar      = clean($_POST["notlar"] ?? "");

if ($ad==="" || $soyad==="" || $telefon==="" || $sube==="" || $kisi_sayisi<=0 || $tarih==="" || $saat==="") {
  header("Location: index.php?ok=1#reservation");
  exit;
}

$allowed_branches = ["Galata","Fenerbahçe","Maslak","Bostancı"];
if (!in_array($sube, $allowed_branches, true)) {
  $err="Şube seçimi geçersiz."; goto error_page;
}

$allowed_times = ["12:00","12:30","13:00","13:30","14:00","18:00","18:30","19:00","19:30","20:00","20:30","21:00","21:30","22:00","22:30"];
if (!in_array($saat, $allowed_times, true)) {
  $err="Saat seçimi geçersiz."; goto error_page;
}

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tarih)) { $err="Tarih formatı geçersiz."; goto error_page; }
if (!preg_match('/^\d{10,11}$/', $telefon)) { $err="Telefon 10/11 haneli olmalı."; goto error_page; }
if ($email!=="" && !filter_var($email, FILTER_VALIDATE_EMAIL)) { $err="E-posta formatı geçersiz."; goto error_page; }
if ($kisi_sayisi<1 || $kisi_sayisi>10) { $err="Kişi sayısı 1-10 olmalı."; goto error_page; }
if (mb_strlen($notlar)>500) { $err="Notlar max 500 karakter."; goto error_page; }

$dt = DateTime::createFromFormat('Y-m-d H:i', $tarih." ".$saat);
if (!$dt) { $err="Tarih/saat birleştirilemedi."; goto error_page; }
$reservationDateStr = $dt->format('Y-m-d H:i:s');

$fullName = trim($ad." ".$soyad);

/** DUP (sadece aktif) */
$sql_dup = "SELECT COUNT(*) AS cnt
            FROM dbo.Reservations
            WHERE telefon=? AND sube=? AND tarih=? AND saat=? AND durum='aktif'";
$st_dup = sqlsrv_query($conn, $sql_dup, [$telefon,$sube,$tarih,$saat]);
if ($st_dup === false) sql_fail("DUP hata");
$cnt = (int)(sqlsrv_fetch_array($st_dup, SQLSRV_FETCH_ASSOC)['cnt'] ?? 0);
if ($cnt > 0) { $err="Aynı telefon/şube/tarih/saat için aktif rezervasyon var."; goto error_page; }

/** Kapasite (sadece aktif) */
$MAX_PER_SLOT = 20;
$sql_cap = "SELECT COUNT(*) AS cnt
            FROM dbo.Reservations
            WHERE sube=? AND tarih=? AND saat=? AND durum='aktif'";
$st_cap = sqlsrv_query($conn, $sql_cap, [$sube,$tarih,$saat]);
if ($st_cap === false) sql_fail("Kapasite hata");
$cap = (int)(sqlsrv_fetch_array($st_cap, SQLSRV_FETCH_ASSOC)['cnt'] ?? 0);
if ($cap >= $MAX_PER_SLOT) { $err="Bu slot dolu. Başka saat seç."; goto error_page; }

/** INSERT */
$sql_ins = "INSERT INTO dbo.Reservations
(fullName, phone, reservationDate, personCount,
 ad, soyad, telefon, email, sube, kisi_sayisi, tarih, saat, notlar, durum)
VALUES
(?, ?, CONVERT(datetime2, ?, 120), ?,
 ?, ?, ?, ?, ?, ?, ?, ?, ?, 'aktif')";
$params = [
  $fullName, $telefon, $reservationDateStr, $kisi_sayisi,
  $ad, $soyad, $telefon, ($email===""?null:$email), $sube, $kisi_sayisi, $tarih, $saat, ($notlar===""?null:$notlar)
];

$st_ins = sqlsrv_query($conn, $sql_ins, $params);
if ($st_ins === false) sql_fail("INSERT hata");

header("Location: index.php?ok=1#reservation");
exit;

error_page:
$errSafe = htmlspecialchars($err ?? 'Hata oluştu', ENT_QUOTES, 'UTF-8');
echo "<h2>Rezervasyon Uyarısı</h2><p>{$errSafe}</p><a href='index.php#reservation'>Geri dön</a>";
