<?php
$host = "localhost";
$db   = "freshmart";
$user = "root";
$pass = "Vishal@2004";

try {
    $pdo = new PDO(
    "mysql:host=localhost;port=3307;dbname=freshmart;charset=utf8",
    $user,
    $pass
);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB ERROR: " . $e->getMessage());
}