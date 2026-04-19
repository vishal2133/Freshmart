<?php
require_once "../../includes/admin-auth.php";
require_once "../../includes/header.php";
require_once "../../config/database.php";

/* Stats */
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalRevenue = $pdo->query("SELECT SUM(total) FROM orders WHERE payment_status='paid'")->fetchColumn();
?>

<h2>Admin Dashboard</h2>

<div class="admin-stats">
    <div class="stat-card">
        <h3>Total Users</h3>
        <p><?= $totalUsers ?></p>
    </div>

    <div class="stat-card">
        <h3>Total Orders</h3>
        <p><?= $totalOrders ?></p>
    </div>

    <div class="stat-card">
        <h3>Total Revenue</h3>
        <p>₹<?= $totalRevenue ?? 0 ?></p>
    </div>
</div>

<a href="orders.php">Manage Orders</a> |
<a href="users.php">View Users</a> |
<a href="products.php">Manage Products</a>

<?php require_once "../../includes/footer.php"; ?>
