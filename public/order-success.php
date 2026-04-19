<?php
require_once __DIR__ . "/../includes/header.php";
?>

<h2>Order Placed Successfully 🎉</h2>
<p>Your Order ID is: <strong><?= htmlspecialchars($_GET["order_id"] ?? "") ?></strong></p>

<a href="shop.php?all=1">Continue Shopping</a>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
