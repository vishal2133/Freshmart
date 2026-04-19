<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "../includes/auth.php";
require_once "../config/database.php";

$cart = $_SESSION["cart"] ?? [];

if (empty($cart)) {
    die("Cart is empty.");
}

$total = 0;
$items = [];

// Calculate total
foreach ($cart as $pid => $qty) {

    $stmt = $pdo->prepare("SELECT price FROM products WHERE id = ?");
    $stmt->execute([$pid]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        die("Invalid product in cart.");
    }

    $subtotal = $product["price"] * $qty;
    $total += $subtotal;

    $items[] = [
        "product_id" => $pid,
        "quantity"   => $qty,
        "price"      => $product["price"]
    ];
}

/* ================================
   CREATE DATABASE ORDER (PENDING)
   ================================ */

$stmt = $pdo->prepare(
    "INSERT INTO orders (user_id, total, payment_status) 
     VALUES (?, ?, 'pending')"
);

$stmt->execute([$_SESSION["user_id"], $total]);
$orderId = $pdo->lastInsertId();

if (!$orderId) {
    die("Order creation failed.");
}

/* ================================
   INSERT ORDER ITEMS
   ================================ */

$stmt = $pdo->prepare("
    INSERT INTO order_items (order_id, product_id, quantity, price)
    VALUES (?, ?, ?, ?)
");

foreach ($items as $item) {
    $stmt->execute([
        $orderId,
        $item["product_id"],
        $item["quantity"],
        $item["price"]
    ]);
}

/* ================================
   SIMULATED PAYMENT FLOW
   ================================ */

unset($_SESSION["cart"]);

header("Location: payment.php?order_id=" . $orderId);
exit;
echo "Checkout reached end successfully";
die();

?>
