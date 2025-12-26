<?php
$cfg = require __DIR__ . '/config.php';

$info = [
  "Database" => $cfg['database'],
  "CharacterSet" => $cfg['charset']
];

if (!empty($cfg['user'])) {
  $info["UID"] = $cfg['user'];
  $info["PWD"] = $cfg['password'];
}

$conn = sqlsrv_connect($cfg['server'], $info);

if ($conn === false) {
  die(print_r(sqlsrv_errors(), true));
}

echo "OK: MSSQL baglandi";
