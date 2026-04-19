<?php
require_once "../../includes/admin-auth.php";
require_once "../../includes/header.php";
require_once "../../config/database.php";

$orders = $pdo->query("
    SELECT orders.*, users.name 
    FROM orders 
    JOIN users ON orders.user_id = users.id
    ORDER BY orders.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>All Orders</h2>

<table border="1" cellpadding="10">
<tr>
    <th>ID</th>
    <th>User</th>
    <th>Total</th>
    <th>Status</th>
</tr>

<?php foreach ($orders as $o): ?>
<tr>
    <td><?= $o["id"] ?></td>
    <td><?= htmlspecialchars($o["name"]) ?></td>
    <td>₹<?= $o["total"] ?></td>
    <td><?= $o["payment_status"] ?></td>
</tr>
<?php endforeach; ?>
</table>

<?php require_once "../../includes/footer.php"; ?>
