<?php
session_start();
require_once __DIR__ . "/../config/database.php";

$_SESSION["cart"] = $_SESSION["cart"] ?? [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 🚨 Require login only when modifying cart
    if (!isset($_SESSION["user_id"])) {
        $_SESSION["flash_message"] = "Please login or register to add items to your cart.";
        $_SESSION["redirect_after_login"] = "cart.php";
        header("Location: login.php");
        exit;
    }

}
if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $action = $_POST["action"] ?? "add";
    $id     = (int)($_POST["product_id"] ?? 0);



    // ADD TO CART (from product page)
    if ($action === "add") {
        $qty = (int)($_POST["qty"] ?? 1);

        if ($id > 0 && $qty > 0) {
            if (isset($_SESSION["cart"][$id])) {
                $_SESSION["cart"][$id] += $qty;
            } else {
                $_SESSION["cart"][$id] = $qty;
            }
        }
    }
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (!isset($_SESSION["user_id"])) {
        $_SESSION["flash_message"] = "Please login to add items.";
        header("Location: login.php");
        exit;
    }

    $action = $_POST["action"] ?? "add";
    $id     = (int)($_POST["product_id"] ?? 0);
    $qty    = (int)($_POST["qty"] ?? 1);

    if ($action === "add" && $id > 0 && $qty > 0) {
        $_SESSION["cart"][$id] = ($_SESSION["cart"][$id] ?? 0) + $qty;
    }

    if ($action === "update" && $id > 0 && $qty > 0) {
        $_SESSION["cart"][$id] = $qty;
    }

    if ($action === "remove" && $id > 0) {
        unset($_SESSION["cart"][$id]);
    }

    // 🔥 IMPORTANT: Redirect back
    $redirect = $_SERVER["HTTP_REFERER"] ?? "shop.php?all=1";
    header("Location: " . $redirect);
    exit;
}


    // UPDATE QUANTITY
    if ($action === "update") {
        $qty = (int)($_POST["qty"] ?? 1);

        if ($id > 0 && $qty > 0 && isset($_SESSION["cart"][$id])) {
            $_SESSION["cart"][$id] = $qty; // 🔥 replace, not add
        }
    }

    // REMOVE ITEM
    if ($action === "remove") {
        if ($id > 0 && isset($_SESSION["cart"][$id])) {
            unset($_SESSION["cart"][$id]);
        }
    }
}

$cart = $_SESSION["cart"];
?>


<h2>Your Cart</h2>

<?php if (empty($cart)): ?>
    <p>Cart is empty.</p>
<?php else: ?>

<?php
$total = 0;

foreach ($cart as $pid => $qty):

    $stmt = $pdo->prepare(
        "SELECT name, price FROM products WHERE id = ?"
    );
    $stmt->execute([$pid]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) continue;

    $subtotal = $product["price"] * $qty;
    $total += $subtotal;
?>
<div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">

    <strong><?= htmlspecialchars($product["name"]) ?></strong><br>
    Price: ₹<?= $product["price"] ?><br>

    <!-- UPDATE FORM -->
    <form method="POST" style="display:inline;">
        <input type="hidden" name="product_id" value="<?= $pid ?>">
        <input type="hidden" name="action" value="update">
        <input type="number" name="qty" value="<?= $qty ?>" min="1">
        <button type="submit">Update</button>
    </form>

    <!-- REMOVE FORM -->
    <form method="POST" style="display:inline;">
        <input type="hidden" name="product_id" value="<?= $pid ?>">
        <input type="hidden" name="action" value="remove">
        <button type="submit">Remove</button>
    </form>

    <p>Subtotal: ₹<?= $subtotal ?></p>
</div>
<?php endforeach; ?>

<hr>
<h3>Total: ₹<?= $total ?></h3>
<div class="cart-actions">

    <a href="shop.php?all=1"
       class="btn-secondary">
        ← Continue Shopping
    </a>


</div>

<?php endif; ?>
<hr>

<a href="checkout.php"
   style="display:inline-block;
          padding:10px 20px;
          background:green;
          color:white;
          text-decoration:none;">
    Proceed to Checkout
</a>


