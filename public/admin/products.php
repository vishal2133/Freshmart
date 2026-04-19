<?php
require_once "../../includes/admin-auth.php";
require_once "../../includes/header.php";
require_once "../../config/database.php";

/* DELETE PRODUCT */
if (isset($_GET["delete"])) {
    $id = (int)$_GET["delete"];
    $pdo->prepare("DELETE FROM products WHERE id = ?")->execute([$id]);
    header("Location: products.php");
    exit;
}

/* ADD PRODUCT */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = $_POST["name"];
    $price = $_POST["price"];
    $unit = $_POST["unit"];
    $stock = $_POST["stock"];
    $category_id = $_POST["category_id"];

    $pdo->prepare("
        INSERT INTO products (name, price, unit, stock, category_id)
        VALUES (?, ?, ?, ?, ?)
    ")->execute([$name, $price, $unit, $stock, $category_id]);

    header("Location: products.php");
    exit;
}

/* FETCH DATA */
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")
                ->fetchAll(PDO::FETCH_ASSOC);

$categories = $pdo->query("SELECT * FROM categories")
                  ->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Manage Products</h2>

<h3>Add New Product</h3>

<form method="POST" class="admin-form">
    <input type="text" name="name" placeholder="Product Name" required>
    <input type="number" name="price" placeholder="Price" required>
    <input type="text" name="unit" placeholder="Unit (kg, piece)" required>
    <input type="number" name="stock" placeholder="Stock" required>

    <select name="category_id" required>
        <?php foreach ($categories as $c): ?>
            <option value="<?= $c["id"] ?>">
                <?= htmlspecialchars($c["name"]) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit">Add Product</button>
</form>

<hr>

<h3>Existing Products</h3>

<table class="admin-table">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Price</th>
    <th>Stock</th>
    <th>Action</th>
</tr>

<?php foreach ($products as $p): ?>
<tr>
    <td><?= $p["id"] ?></td>
    <td><?= htmlspecialchars($p["name"]) ?></td>
    <td>₹<?= $p["price"] ?></td>
    <td><?= $p["stock"] ?></td>
    <td>
        <a href="?delete=<?= $p["id"] ?>" 
           onclick="return confirm('Delete this product?')">
           Delete
        </a>
    </td>
</tr>
<?php endforeach; ?>
</table>

<?php require_once "../../includes/footer.php"; ?>
