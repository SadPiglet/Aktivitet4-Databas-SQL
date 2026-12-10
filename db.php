<?php
$dsn = 'mysql:dbname=activity4;host=localhost;port=3306;charset=utf8mb4';
$user = 'root';
$password = '';

try {
  $pdo = new PDO($dsn, $user, $password, array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
} catch (PDOException $e) {
  echo 'Connection failed: ' . $e->getMessage();
}