<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FreshMart</title>

    <!-- Your existing CSS -->
    <link rel="stylesheet" href="/Freshmart/public/assets/css/theme.css">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        /* Minimal layout helpers (safe to keep here for now) */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f6f6f6;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: auto;
        }

        .navbar {
            background: #2e7d32;
            padding: 12px 0;
        }

        .navbar .container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar a {
            color: #fff;
            text-decoration: none;
            margin-right: 15px;
            font-weight: 500;
        }

        .navbar a:hover {
            text-decoration: underline;
        }

        .brand-name {
            font-family: "Poppins", "Segoe UI", sans-serif;
            font-size: 26px;          /* Bigger, but not overpowering */
            font-weight: 700;
            letter-spacing: 0.5px;
            color: #ffffff;
            text-decoration: none;
        }

        .brand-name:hover {
            opacity: 0.9;
            text-decoration: none;
        }


        .content {
            padding: 20px 0;
        }
  /* Full-page auth layout */
        .auth-wrapper {
            min-height: calc(100vh - 140px);
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0f2f5;
        }

        /* Large central panel */
        .auth-panel {
            display: flex;
            width: 800px;
            max-width: 95%;
            min-height: 420px;
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
            overflow: hidden;
        }

        /* Left info section */
        .auth-info {
            flex: 1;
            background: #2e7d32;
            color: #ffffff;
            padding: 40px;
        }

        .auth-info h2 {
            font-size: 28px;
            margin-bottom: 15px;
        }

        .auth-info p {
            font-size: 16px;
            line-height: 1.6;
        }

        /* Right form section */
        .auth-form {
            flex: 1;
            padding: 40px;
        }

        .auth-form h2 {
            margin-bottom: 20px;
        }

        .auth-form input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            font-size: 15px;
        }

        .auth-form button {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            background: #2e7d32;
            color: #ffffff;
            border: none;
            cursor: pointer;
        }

        .auth-form button:hover {
            background: #256428;
        }
        /* Product grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
        }

        /* Product card */
        .product-card {
            background: #fff;
            padding: 16px;
            border-radius: 6px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .product-card h4 {
            margin: 0 0 10px;
            font-size: 18px;
        }

        .product-card p {
            margin: 0 0 15px;
            color: #444;
        }

        .product-card .price {
            font-weight: bold;
            margin-bottom: 15px;
        }

        .product-card a.btn {
            text-align: center;
            padding: 10px;
            background: #2e7d32;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
        }

        .product-card a.btn:hover {
            background: #256428;
        }
            .product-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 4px;
            margin-bottom: 12px;
        }



    </style>
</head>
<body>


<nav class="navbar <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'transparent-nav' : '' ?>">

    <div class="container">
        <div class="brand">
            <a href="index.php">FreshMart</a>
    </div>


        <div class="nav-links">
            <a href="shop.php?all=1">Shop</a>

            <?php if (isset($_SESSION["user_id"])): ?>
                <?php
                $cartCount = 0;
                if (!empty($_SESSION["cart"])) {
                    foreach ($_SESSION["cart"] as $qty) {
                        $cartCount += $qty;
                    }
                }
                ?>

                <a href="/Freshmart/public/cart.php" class="nav-cart">
                    Cart
                    <?php if ($cartCount > 0): ?>
                        <span class="cart-badge"><?= $cartCount ?></span>
                    <?php endif; ?>
                </a>

                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container content">
