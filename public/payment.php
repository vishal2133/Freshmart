<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "../includes/auth.php";
require_once "../config/database.php";
require_once "../includes/header.php";

$orderId = $_GET['order_id'] ?? 0;

$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$orderId]);
$order = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Invalid order.");
}
?>

<div style="max-width:500px;margin:100px auto;text-align:center;">
    
    <h2>Secure Payment</h2>
    <p>Total Amount: <strong>₹<?= htmlspecialchars($order["total"]) ?></strong></p>

    <form action="verify-payment.php" method="POST">
        <input type="hidden" name="order_id" value="<?= $orderId ?>">
        
        <button type="submit" class="btn-primary">
            Pay Now
        </button>
    </form>

    <br><br>

    <a href="cart.php" style="color:red;">Cancel Payment</a>

</div>

<?php require_once "../includes/footer.php"; ?>
