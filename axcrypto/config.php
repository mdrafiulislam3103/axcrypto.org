<?php
session_start();
$host = 'localhost';          // usually localhost
$dbname = 'axcrypto_db';
$user = 'root';               // change to your DB username
$pass = '';                   // change to your DB password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
?>