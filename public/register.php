<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/../includes/header.php";
require_once __DIR__ . "/../config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name  = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $pass  = $_POST["password"] ?? "";

    if ($name && $email && $pass) {

        // 2️⃣ HASH THE PASSWORD (THIS WAS MISSING)
        $hashed = password_hash($pass, PASSWORD_BCRYPT);

        // 3️⃣ Insert into database
        $stmt = $pdo->prepare(
            "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
        );
        $stmt->execute([$name, $email, $hashed]);

        $message = "Registration successful. Please login.";
    } else {
        $message = "All fields are required";
    }
}
?>

<div class="auth-wrapper">
    <div class="auth-panel">

        <!-- Left info panel -->
        <div class="auth-info">
            <h2>Create Account</h2>
            <p>
                Join FreshMart to shop fresh products,
                track your orders, and enjoy secure checkout.
            </p>
        </div>

        <!-- Right register form -->
        <div class="auth-form">
            <h2>Register</h2>

            <?php if (!empty($message)): ?>
                <p style="color:red;"><?= htmlspecialchars($message) ?></p>
            <?php endif; ?>

            <form method="POST">
                <input type="text" name="name" placeholder="Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Register</button>
            </form>
        </div>

    </div>
</div>
