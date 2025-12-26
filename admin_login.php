<?php
$config = require __DIR__ . '/config.php';

$ADMIN_PASS = "admin123";

$pass = $_POST['pass'] ?? '';
if ($pass !== $ADMIN_PASS) {
  header("Location: index.php?err=1");
  exit;
}

header("Location: admin.php?pass=" . urlencode($pass));
exit;
