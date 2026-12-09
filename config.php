<?php
$host = 'localhost'; $db = 'kafe_yonetim'; $user = 'root'; $pass = '';
try {
  $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
  ]);
} catch (PDOException $e) {
  exit('Veritabanı bağlantısı kurulamadı. database.sql dosyasını phpMyAdmin üzerinden içe aktarın.');
}
