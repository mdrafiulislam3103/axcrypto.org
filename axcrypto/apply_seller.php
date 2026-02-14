<?php
require 'config.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $reference = $_POST['reference'];

    // File uploads (simplified)
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
    $nid = $target_dir . time() . '_nid_' . basename($_FILES["nid"]["name"]);
    $passport = $target_dir . time() . '_passport_' . basename($_FILES["passport"]["name"]);
    $cheque = $target_dir . time() . '_cheque_' . basename($_FILES["cheque"]["name"]);
    move_uploaded_file($_FILES["nid"]["tmp_name"], $nid);
    move_uploaded_file($_FILES["passport"]["tmp_name"], $passport);
    move_uploaded_file($_FILES["cheque"]["tmp_name"], $cheque);

    $stmt = $pdo->prepare("INSERT INTO seller_applications (fullname, phone, nid_path, passport_path, cheque_path, reference_number) VALUES (?,?,?,?,?,?)");
    if ($stmt->execute([$fullname, $phone, $nid, $passport, $cheque, $reference])) {
        echo "success";
    } else {
        echo "Application failed.";
    }
}
?>