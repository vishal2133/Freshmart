
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/../includes/header.php";
require_once __DIR__ . "/../config/database.php";


// 1️⃣ Validate product id from URL
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    echo "Invalid product";
    exit;
}

$id = (int) $_GET["id"];

// 2️⃣ Fetch product from DB
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

// 3️⃣ Ensure product exists
if (!$product) {
    echo "Product not found";
    exit;
}
if (isset($_SESSION["cart_message"])) {
    echo "<p style='color:green'>" . $_SESSION["cart_message"] . "</p>";
    unset($_SESSION["cart_message"]);
}

?>
<img src="/Freshmart/public/assets/images/<?= htmlspecialchars($product['image']) ?>"
     style="width:100%; max-width:400px; border-radius:6px; margin-bottom:20px;">
<h2><?= htmlspecialchars($product["name"]) ?></h2>
<p>₹<?= $product["price"] ?> / <?= $product["unit"] ?></p>
<p>Stock: <?= $product["stock"] ?></p>

<!-- 4️⃣ Add to Cart form -->
<form method="POST" action="cart.php">
    <input type="hidden" name="product_id" value="<?= $product["id"] ?>">
    <input type="number" name="qty" value="1" min="1">
    <button type="submit">Add to Cart</button>
</form>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
