<?php
require_once __DIR__ . "/../includes/header.php";
require_once __DIR__ . "/../config/database.php";
$sort = $_GET["sort"] ?? "latest";

$sortMap = [
    "latest"     => "id DESC",
    "price_asc"  => "price ASC",
    "price_desc" => "price DESC",
    "name_asc"   => "name ASC"
];

$orderBy = $sortMap[$sort] ?? $sortMap["latest"];

$limit = 8;

$page = isset($_GET["page"]) && is_numeric($_GET["page"])
    ? (int)$_GET["page"]
    : 1;

$page = max($page, 1);
$offset = ($page - 1) * $limit;

$catId = $_GET["cat"] ?? null;
$showAll = isset($_GET["all"]);


/* Count total products */
if ($catId) {
    $countStmt = $pdo->prepare(
        "SELECT COUNT(*) FROM products WHERE category_id = ?"
    );
    $countStmt->execute([$catId]);

    $stmt = $pdo->prepare(
        "SELECT * FROM products
         WHERE category_id = ?
         ORDER BY $orderBy
         LIMIT $limit OFFSET $offset"
    );
    $stmt->execute([$catId]);
}
else {
    $countStmt = $pdo->query("SELECT COUNT(*) FROM products");

    $stmt = $pdo->prepare(
        "SELECT * FROM products
         ORDER BY $orderBy
         LIMIT $limit OFFSET $offset"
    );
    $stmt->execute();
}


$totalProducts = $countStmt->fetchColumn();
$totalPages = ceil($totalProducts / $limit);

/* Fetch products */
if ($catId) {
    // Category-specific products
    $countStmt = $pdo->prepare(
        "SELECT COUNT(*) FROM products WHERE category_id = ?"
    );
    $countStmt->execute([$catId]);

    $stmt = $pdo->prepare(
        "SELECT * FROM products
         WHERE category_id = ?
         LIMIT $limit OFFSET $offset"
    );
    $stmt->execute([$catId]);

} else {
    $countStmt = $pdo->query("SELECT COUNT(*) FROM products");

    $stmt = $pdo->prepare(
        "SELECT * FROM products
         ORDER BY $orderBy
         LIMIT $limit OFFSET $offset"
    );
    $stmt->execute();
}


$totalProducts = $countStmt->fetchColumn();
$totalPages = ceil($totalProducts / $limit);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC); ?>

<form method="GET" style="margin-bottom:20px;">
    <?php if ($catId): ?>
        <input type="hidden" name="cat" value="<?= $catId ?>">
    <?php endif; ?>
    <input type="hidden" name="page" value="1">

    <select name="sort" onchange="this.form.submit()">
        <option value="latest"     <?= $sort=="latest" ? "selected" : "" ?>>Latest</option>
        <option value="price_asc"  <?= $sort=="price_asc" ? "selected" : "" ?>>Price: Low to High</option>
        <option value="price_desc" <?= $sort=="price_desc" ? "selected" : "" ?>>Price: High to Low</option>
        <option value="name_asc"   <?= $sort=="name_asc" ? "selected" : "" ?>>Name: A–Z</option>
    </select>
</form>



<h2>Products</h2>

<?php if (empty($products)): ?>
    <p>No products found.</p>
<?php else: ?>

<div class="product-grid">

<?php foreach ($products as $p): ?>
    <div class="product-card">
        <div>
            <img src="/Freshmart/public/assets/images/<?= htmlspecialchars($p['image']) ?>"
                 alt="<?= htmlspecialchars($p['name']) ?>">

            <h4><?= htmlspecialchars($p["name"]) ?></h4>
            <p class="price">
                ₹<?= $p["price"] ?> / <?= htmlspecialchars($p["unit"]) ?>
            </p>
        </div>

        <a class="btn" href="product.php?id=<?= $p["id"] ?>">
            View Product
        </a>
    </div>
<?php endforeach; ?>

</div>

<!-- Pagination -->
<div style="margin-top:30px; text-align:center;">

<?php if ($page > 1): ?>
    <a href="?<?= $catId ? 'cat='.$catId.'&' : '' ?>page=<?= $page - 1 ?>">
        ← Previous
    </a>
<?php endif; ?>

<?php for ($i = 1; $i <= $totalPages; $i++): ?>
    <a href="?<?= $catId ? 'cat='.$catId.'&' : '' ?>page=<?= $i ?>"
       style="margin:0 6px; <?= $i == $page ? 'font-weight:bold;' : '' ?>">
        <?= $i ?>
    </a>
<?php endfor; ?>

<?php if ($page < $totalPages): ?>
    <a href="?<?= $catId ? 'cat='.$catId.'&' : '' ?>page=<?= $page + 1 ?>">
        Next →
    </a>
<?php endif; ?>

</div>

<?php endif; ?>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
