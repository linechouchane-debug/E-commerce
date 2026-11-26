<?php
session_start();
require_once('../cnx.php');
require_once('../nav.php');

if(($_SESSION['user_role'] ?? null) != 'admin') {
    header('Location: ../client/index.php');
    exit;
}

$produits = $conn->query("SELECT COUNT(*) as count FROM produits")->fetch()['count'];
$commandes = $conn->query("SELECT COUNT(*) as count FROM commandes")->fetch()['count'];
$users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch()['count'];
?>

<div class="container">
    <h1>Admin Dashboard</h1>
    
    <div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:20px;">
        <div style="border:1px solid #ddd; padding:20px;">
            <h3>Products</h3>
            <p style="font-size:2em;"><?= $produits ?></p>
            <a href="produits.php">Manage</a>
        </div>
        
        <div style="border:1px solid #ddd; padding:20px;">
            <h3>Orders</h3>
            <p style="font-size:2em;"><?= $commandes ?></p>
            <a href="commandes.php">Manage</a>
        </div>
        
        <div style="border:1px solid #ddd; padding:20px;">
            <h3>Users</h3>
            <p style="font-size:2em;"><?= $users ?></p>
        </div>
    </div>
</div>
</body>
</html>