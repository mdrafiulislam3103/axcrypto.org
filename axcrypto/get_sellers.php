<?php
require 'config.php';
$stmt = $pdo->query("SELECT phone, methods FROM sellers WHERE verified = 1");
$sellers = $stmt->fetchAll(PDO::FETCH_ASSOC);
header('Content-Type: application/json');
echo json_encode($sellers);
?>