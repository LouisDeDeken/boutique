<?php
session_start();
require '../../assets/db/db.php';

if (empty($_SESSION['discord_user'])) {
    header("Location: ../index.php");
    exit;
}

$discord_id = $_SESSION['discord_user']['id'];
$product_id = (int)$_POST['product_id'];

$sql = "
INSERT INTO cart (discord_id, product_id, quantity)
VALUES (?, ?, 1)
ON DUPLICATE KEY UPDATE quantity = quantity + 1
";

$stmt = $pdo->prepare($sql);
$stmt->execute([$discord_id, $product_id]);

header("Location: ../panier.php");
exit;