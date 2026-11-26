<?php
if(!isset($_SESSION)) session_start();
$user_id = $_SESSION['user_id'] ?? null;
$user_nom = $_SESSION['user_nom'] ?? null;
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TechShop</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<nav class="navbar">
    <a href="../client/index.php">🛍️ TechShop</a>
    
    <?php if($user_id): ?>
        <span><?= $user_nom ?></span>
        <a href="../client/panier.php">🛒 Panier</a>
        <form method="POST" action="../auth/logout.php" style="display:inline;">
            <button type="submit">Logout</button>
        </form>
    <?php else: ?>
        <a href="../auth/login.php">Login</a>
        <a href="../auth/register.php">Register</a>
    <?php endif; ?>
</nav>