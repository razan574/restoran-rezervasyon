<?php
$config = require __DIR__ . '/config.php';

$ADMIN_PASS = "admin123"; // ✅ admin.php ile aynı
if (!isset($_GET['pass']) || $_GET['pass'] !== $ADMIN_PASS) {
  http_response_code(403);
  die("403 - Yetkisiz");
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) die("Geçersiz ID");

$conn = sqlsrv_connect($config['server'], [
  "Database" => $config['database'],
  "Uid" => $config['user'],
  "PWD" => $config['password'],
  "CharacterSet" => $config['charset'] ?? 'UTF-8'
]);
if ($conn === false) die("<pre>" . print_r(sqlsrv_errors(), true) . "</pre>");

$sql = "UPDATE dbo.Reservations
        SET durum='iptal', iptal_tarihi = SYSDATETIME()
        WHERE id = ?";

$stmt = sqlsrv_query($conn, $sql, [$id]);
if ($stmt === false) die("<pre>" . print_r(sqlsrv_errors(), true) . "</pre>");

header("Location: admin.php?pass=" . urlencode($_GET['pass']));
exit;
