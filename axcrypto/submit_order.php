<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) {
    echo "Please log in first.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $seller_phone = $_POST['seller_phone'];
    $payment_method = $_POST['payment_method'];
    $usd_amount = $_POST['usd_amount'];
    $bdt_amount = $usd_amount * 130;
    $reference = $_POST['reference'];
    $trxid = $_POST['trxid'];

    // Handle file upload (simplified – you should improve security)
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    $screenshot = $target_dir . time() . '_' . basename($_FILES["screenshot"]["name"]);
    move_uploaded_file($_FILES["screenshot"]["tmp_name"], $screenshot);

    $stmt = $pdo->prepare("INSERT INTO buy_orders (user_id, seller_phone, payment_method, usd_amount, bdt_amount, reference_number, transaction_id, screenshot_path) VALUES (?,?,?,?,?,?,?,?)");
    if ($stmt->execute([$user_id, $seller_phone, $payment_method, $usd_amount, $bdt_amount, $reference, $trxid, $screenshot])) {
        echo "success";
    } else {
        echo "Order submission failed.";
    }
}
?>