<?php
$config = require __DIR__ . '/config.php';

/**
 * Admin şifresi (admin.php / iptal.php / export_csv.php ile AYNI olmalı)
 */
$ADMIN_PASS = "admin123";

$pass = $_GET['pass'] ?? '';
if ($pass !== $ADMIN_PASS) { http_response_code(403); die("403 - Yetkisiz"); }

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) die("Geçersiz ID");

$conn = sqlsrv_connect($config['server'], [
  "Database" => $config['database'],
  "Uid" => $config['user'],
  "PWD" => $config['password'],
  "CharacterSet" => $config['charset'] ?? 'UTF-8'
]);
if ($conn === false) die("<pre>".print_r(sqlsrv_errors(), true)."</pre>");
function h($s){
  if ($s instanceof DateTime) $s = $s->format('Y-m-d H:i:s');
  return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}
function clean($s){ return trim($s ?? ''); }

$allowed_branches = ["Galata","Fenerbahçe","Maslak","Bostancı"];
$allowed_times = ["12:00","12:30","13:00","13:30","14:00","18:00","18:30","19:00","19:30","20:00","20:30","21:00","21:30","22:00","22:30"];

$err = "";

// POST ise güncelle
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $ad     = clean($_POST['ad'] ?? '');
  $soyad  = clean($_POST['soyad'] ?? '');
  $telefon= preg_replace('/\D/', '', clean($_POST['telefon'] ?? ''));
  $email  = clean($_POST['email'] ?? '');
  $sube   = clean($_POST['sube'] ?? '');
  $kisi   = (int)clean($_POST['kisi_sayisi'] ?? 0);
  $tarih  = clean($_POST['tarih'] ?? ''); // YYYY-MM-DD
  $saat   = clean($_POST['saat'] ?? '');  // HH:MM
  $notlar = clean($_POST['notlar'] ?? '');

  // Basit validasyon
  if ($ad==="" || $soyad==="" || $telefon==="" || $sube==="" || $kisi<=0 || $tarih==="" || $saat==="") {
    $err = "Zorunlu alanları doldurun.";
  } elseif (!preg_match('/^\d{10,11}$/', $telefon)) {
    $err = "Telefon 10 veya 11 haneli olmalı.";
  } elseif ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $err = "E-posta formatı geçersiz.";
  } elseif ($kisi < 1 || $kisi > 10) {
    $err = "Kişi sayısı 1-10 olmalı.";
  } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tarih)) {
    $err = "Tarih formatı geçersiz.";
  } elseif (!in_array($sube, $allowed_branches, true)) {
    $err = "Şube seçimi geçersiz.";
  } elseif (!in_array($saat, $allowed_times, true)) {
    $err = "Saat seçimi geçersiz.";
  } elseif (mb_strlen($notlar) > 500) {
    $err = "Notlar en fazla 500 karakter olmalıdır.";
  } else {
    // reservationDate / fullName / phone / personCount alanlarını da güncel tut
    $dt = DateTime::createFromFormat('Y-m-d H:i', $tarih . " " . $saat);
    if (!$dt) {
      $err = "Tarih/saat birleştirilemedi.";
    } else {
      $reservationDateStr = $dt->format('Y-m-d H:i:s');
      $fullName = trim($ad . " " . $soyad);

      // DUP kontrol (aynı slot + aynı telefon, sadece aktif, id hariç)
      $sqlDup = "SELECT COUNT(*) AS cnt
                 FROM dbo.Reservations
                 WHERE telefon=? AND sube=? AND tarih=? AND saat=?
                   AND durum='aktif' AND id<>?";
      $stDup = sqlsrv_query($conn, $sqlDup, [$telefon,$sube,$tarih,$saat,$id]);
      if ($stDup === false) {
        $err = "DUP hatası: " . print_r(sqlsrv_errors(), true);
      } else {
        $rowDup = sqlsrv_fetch_array($stDup, SQLSRV_FETCH_ASSOC);
        if ($rowDup && (int)$rowDup['cnt'] > 0) {
          $err = "Aynı telefon/şube/tarih/saat için aktif rezervasyon zaten var.";
        } else {
          // Kapasite (aynı slotta aktif sayısı, id hariç)
          $MAX_PER_SLOT = 20;
          $sqlCap = "SELECT COUNT(*) AS cnt
                     FROM dbo.Reservations
                     WHERE sube=? AND tarih=? AND saat=? AND durum='aktif' AND id<>?";
          $stCap = sqlsrv_query($conn, $sqlCap, [$sube,$tarih,$saat,$id]);
          if ($stCap === false) {
            $err = "Kapasite hatası: " . print_r(sqlsrv_errors(), true);
          } else {
            $rowCap = sqlsrv_fetch_array($stCap, SQLSRV_FETCH_ASSOC);
            if ($rowCap && (int)$rowCap['cnt'] >= $MAX_PER_SLOT) {
              $err = "Bu slot dolu.";
            } else {
              // UPDATE: hem proje kolonları hem de eski kolonlar
              $sqlUp = "UPDATE dbo.Reservations
                        SET
                          ad=?, soyad=?, telefon=?, email=?, sube=?, kisi_sayisi=?, tarih=?, saat=?, notlar=?,
                          fullName=?, phone=?, personCount=?, reservationDate=CONVERT(datetime2, ?, 120)
                        WHERE id=?";
              $params = [
                $ad, $soyad, $telefon,
                ($email===""?null:$email),
                $sube, $kisi,
                $tarih, $saat,
                ($notlar===""?null:$notlar),
                $fullName, $telefon, $kisi, $reservationDateStr,
                $id
              ];

              $stUp = sqlsrv_query($conn, $sqlUp, $params);
              if ($stUp === false) {
                $err = "Güncelleme hatası: " . print_r(sqlsrv_errors(), true);
              } else {
                header("Location: admin.php?pass=" . urlencode($pass));
                exit;
              }
            }
          }
        }
      }
    }
  }
}

// Kaydı çek
$stmt = sqlsrv_query($conn, "SELECT * FROM dbo.Reservations WHERE id=?", [$id]);
$row = $stmt ? sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC) : null;
if (!$row) die("Kayıt bulunamadı.");

// Date alanları bazen DateTime gelebilir -> input için düzelt
$tarihVal = $row['tarih'] ?? '';
if ($tarihVal instanceof DateTime) $tarihVal = $tarihVal->format('Y-m-d');
$saatVal = $row['saat'] ?? '';
?>
<!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Düzenle</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="topbar">
  <div class="container topbar-inner">
    <div class="topbar-left">✏️ Düzenle (ID: <?=h($id)?>)</div>
    <div class="topbar-right">
      <a href="admin.php?pass=<?=h($pass)?>">Geri</a>
    </div>
  </div>
</div>

<div class="container admin-wrap">
  <div class="panel">
    <h2 style="margin-top:0;">Rezervasyon Düzenle</h2>

    <?php if($err): ?>
      <div class="form-error" style="display:block;"><?=h($err)?></div>
    <?php endif; ?>

    <form method="post" class="form">
      <div class="form-row">
        <div class="form-field"><label>Ad</label><input name="ad" value="<?=h($row['ad'] ?? '')?>"></div>
        <div class="form-field"><label>Soyad</label><input name="soyad" value="<?=h($row['soyad'] ?? '')?>"></div>
      </div>

      <div class="form-row">
        <div class="form-field"><label>Telefon</label><input name="telefon" value="<?=h($row['telefon'] ?? '')?>"></div>
        <div class="form-field"><label>Email</label><input name="email" value="<?=h($row['email'] ?? '')?>"></div>
      </div>

      <div class="form-row">
        <div class="form-field">
          <label>Şube</label>
          <select name="sube">
            <?php foreach(["Galata","Fenerbahçe","Maslak","Bostancı"] as $s): ?>
              <option value="<?=h($s)?>" <?= (($row['sube'] ?? '')===$s?'selected':'') ?>><?=h($s)?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-field">
          <label>Kişi</label>
          <input type="number" name="kisi_sayisi" min="1" max="10" value="<?=h($row['kisi_sayisi'] ?? 1)?>">
        </div>
      </div>

      <div class="form-row">
        <div class="form-field"><label>Tarih</label><input type="date" name="tarih" value="<?=h($tarihVal)?>"></div>
        <div class="form-field">
          <label>Saat</label>
          <select name="saat">
            <?php foreach($allowed_times as $t): ?>
              <option value="<?=h($t)?>" <?= ($saatVal===$t?'selected':'') ?>><?=h($t)?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="form-row">
        <div class="form-field" style="grid-column:1/-1;">
          <label>Notlar</label>
          <textarea name="notlar" rows="3"><?=h($row['notlar'] ?? '')?></textarea>
        </div>
      </div>

      <button class="btn btn-submit" type="submit">Kaydet</button>
    </form>
  </div>
</div>
</body>
</html>
