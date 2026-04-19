<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/../includes/auth.php";
require_once __DIR__ . "/../config/database.php";

$orderId = $_POST['order_id'] ?? 0;

if (!$orderId) {
    die("Invalid payment request.");
}

/* =================================
   SIMULATED PAYMENT VERIFICATION
   ================================= */

$stmt = $pdo->prepare("
    UPDATE orders 
    SET payment_status = 'paid',
        payment_id = ?
    WHERE id = ?
");

$stmt->execute([
    "SIMULATED_" . uniqid(),
    $orderId
]);

header("Location: order-success.php?order_id=" . $orderId);
exit;
