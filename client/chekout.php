<?php
session_start();
require_once('../cnx.php');
require_once('../nav.php');

if(!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

if($_POST) {
    // Get cart items
    $stmt = $conn->prepare("SELECT p.*, pa.quantite FROM panier pa JOIN produits p ON pa.produit_id = p.id WHERE pa.user_id = ?");
    $stmt->execute([$user_id]);
    $items = $stmt->fetchAll();
    
    $total = 0;
    foreach($items as $item) {
        $total += $item['prix'] * $item['quantite'];
    }
    
    // Create order
    $stmt = $conn->prepare("INSERT INTO commandes (user_id, total) VALUES (?, ?)");
    $stmt->execute([$user_id, $total]);
    $order_id = $conn->lastInsertId();
    
    // Clear cart
    $conn->prepare("DELETE FROM panier WHERE user_id = ?")->execute([$user_id]);
    
    header('Location: index.php?success=Order #' . $order_id . ' placed!');
    exit;
}

// Get cart items
$stmt = $conn->prepare("SELECT p.*, pa.quantite FROM panier pa JOIN produits p ON pa.produit_id = p.id WHERE pa.user_id = ?");
$stmt->execute([$user_id]);
$items = $stmt->fetchAll();

$total = 0;
foreach($items as $item) {
    $total += $item['prix'] * $item['quantite'];
}
?>

<div class="container">
    <h1>Checkout</h1>
    
    <table border="1" style="width:100%; margin-bottom:20px;">
        <?php foreach($items as $item): ?>
            <tr>
                <td><?= $item['nom'] ?></td>
                <td>$<?= $item['prix'] ?> x <?= $item['quantite'] ?></td>
                <td>$<?= $item['prix'] * $item['quantite'] ?></td>
            </tr>
        <?php endforeach; ?>
        <tr style="font-weight:bold;">
            <td colspan="2">TOTAL:</td>
            <td>$<?= $total ?></td>
        </tr>
    </table>
    
    <form method="POST">
        <button type="submit">Confirm Order</button>
    </form>
</div>
</body>
</html>