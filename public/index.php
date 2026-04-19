<?php
require_once __DIR__ . "/../includes/header.php";
require_once __DIR__ . "/../config/database.php";

/* Fetch categories (if needed later dynamically) */
$stmt = $pdo->query("SELECT * FROM categories");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

/* Fetch featured products */
$stmt = $pdo->query("SELECT * FROM products ORDER BY id DESC LIMIT 4");
$featured = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<link rel="stylesheet" href="/Freshmart/public/assets/css/theme.css">



<!-- HERO SECTION -->
<section class="hero">
    <div class="hero-content">
        <h1>Fresh Groceries Delivered Daily</h1>
        <p>Farm fresh vegetables, fruits, dairy and more at your doorstep.</p>
        <a href="shop.php?all=1" class="btn-primary">Shop Now</a>
    </div>
</section>

<!-- CATEGORY SECTION -->
<section class="home-categories">
    <h2>Shop by Category</h2>
    <div class="category-grid">

        <div class="category-card">
            <img src="/Freshmart/public/assets/images/vegetables.jpg">
            <h4>Vegetables</h4>
        </div>

        <div class="category-card">
            <img src="/Freshmart/public/assets/images/fruits.jpg">
            <h4>Fruits</h4>
        </div>

        <div class="category-card">
            <img src="/Freshmart/public/assets/images/meats.jpg">
            <h4>Meat</h4>
        </div>

        <div class="category-card">
            <img src="/Freshmart/public/assets/images/fish.jpg">
            <h4>Fish</h4>
        </div>

    </div>
</section>

<!-- FEATURED PRODUCTS -->
<section class="featured-products">
    <h2>Featured Products</h2>
    <div class="product-grid">

        <?php foreach ($featured as $p): ?>
            <div class="product-card">
                <img src="/Freshmart/public/assets/images/<?= htmlspecialchars($p['image']) ?>">
                <h4><?= htmlspecialchars($p['name']) ?></h4>
                <p>₹<?= $p['price'] ?> / <?= $p['unit'] ?></p>
                <a href="product.php?id=<?= $p['id'] ?>" class="btn-primary">
                    View Product
                </a>
            </div>
        <?php endforeach; ?>

    </div>
</section>

<!-- WHY US SECTION -->
<section class="why-us">
    <h2>Why Choose FreshMart?</h2>
    <div class="why-grid">
        <div>
            <h4>🚚 Fast Delivery</h4>
            <p>Same-day delivery available.</p>
        </div>
        <div>
            <h4>🥬 Farm Fresh</h4>
            <p>Directly sourced from farmers.</p>
        </div>
        <div>
            <h4>💳 Secure Payment</h4>
            <p>Multiple secure payment methods.</p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
