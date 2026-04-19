<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once "../../includes/admin-auth.php";
require_once "../../includes/header.php";
require_once "../../config/database.php";

$users = $pdo->query("SELECT id, name, email, role FROM users ORDER BY id DESC")
             ->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>All Users</h2>

<table class="admin-table">
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Role</th>
</tr>

<?php foreach ($users as $u): ?>
<tr>
    <td><?= $u["id"] ?></td>
    <td><?= htmlspecialchars($u["name"]) ?></td>
    <td><?= htmlspecialchars($u["email"]) ?></td>
    <td><?= $u["role"] ?></td>
</tr>
<?php endforeach; ?>
</table>

<?php require_once "../../includes/footer.php"; ?>
