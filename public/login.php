<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
require_once __DIR__ . "/../config/database.php";

$message = "";

// 🔥 Process login BEFORE any HTML output
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $pass  = $_POST["password"] ?? "";

    if ($email === "" || $pass === "") {
        $message = "Email and password are required";
    } else {

        $stmt = $pdo->prepare(
            "SELECT id, name, email, password FROM users WHERE email = ?"
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($pass, $user["password"])) {

            $_SESSION["user_id"]   = $user["id"];
            $_SESSION["user_name"] = $user["name"];

            // Redirect properly
            if (isset($_SESSION["redirect_after_login"])) {
                $redirect = $_SESSION["redirect_after_login"];
                unset($_SESSION["redirect_after_login"]);
                header("Location: $redirect");
                exit;
            }

            header("Location: index.php");
            exit;

        } else {
            $message = "Invalid email or password";
        }
    }
}

// ✅ Include header AFTER processing
require_once __DIR__ . "/../includes/header.php";
?>

<div class="auth-wrapper">
    <div class="auth-panel">

        <!-- Left info panel -->
        <div class="auth-info">
            <h2>Welcome Back</h2>
            <p>
                Login to continue shopping fresh groceries,
                manage your cart, and place orders securely.
            </p>
            <p>
                New here? Register and start shopping in minutes.
            </p>
        </div>

        <!-- Right login form -->
        <div class="auth-form">
            <h2>Login</h2>

            <?php if (!empty($message)): ?>
                <p style="color:red;">
                    <?= htmlspecialchars($message) ?>
                </p>
            <?php endif; ?>

            <?php if (isset($_SESSION["flash_message"])): ?>
                <div style="padding:10px;background:#ffc107;color:black;text-align:center;margin-bottom:15px;">
                    <?= $_SESSION["flash_message"] ?>
                </div>
                <?php unset($_SESSION["flash_message"]); ?>
            <?php endif; ?>

            <form method="POST">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Login</button>
            </form>
        </div>

    </div>
</div>

<?php require_once __DIR__ . "/../includes/footer.php"; ?>
