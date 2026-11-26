<?php
session_start();
require_once('../cnx.php');
require_once('../nav.php');

if(!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// ADD to cart
if($_POST && $_POST['action'] == 'add') {
    $produit_id = $_POST['produit_id'];
    $stmt = $conn->prepare("SELECT * FROM panier WHERE user_id = ? AND produit_id = ?");
    $stmt->execute([$user_id, $produit_id]);
    
    if($stmt->fetch()) {
        $conn->prepare("UPDATE panier SET quantite = quantite + 1 WHERE user_id = ? AND produit_id = ?")->execute([$user_id, $produit_id]);
    } else {
        $conn->prepare("INSERT INTO panier (user_id, produit_id, quantite) VALUES (?, ?, 1)")->execute([$user_id, $produit_id]);
    }
}

// REMOVE
if($_GET['remove'] ?? false) {
    $conn->prepare("DELETE FROM panier WHERE id = ? AND user_id = ?")->execute([$_GET['remove'], $user_id]);
}

// GET cart items
$stmt = $conn->prepare("SELECT p.*, pa.id as cart_id, pa.quantite FROM panier pa JOIN produits p ON pa.produit_id = p.id WHERE pa.user_id = ?");
$stmt->execute([$user_id]);
$items = $stmt->fetchAll();

$total = 0;
foreach($items as $item) {
    $total += $item['prix'] * $item['quantite'];
}
?>

<div class="container">
    <h1>Cart</h1>
    
    <?php if(empty($items)): ?>
        <p>Cart empty! <a href="index.php">Shop now</a></p>
    <?php else: ?>
        <table border="1" style="width:100%; margin-bottom:20px;">
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
            <?php foreach($items as $item): ?>
                <tr>
                    <td><?= $item['nom'] ?></td>
                    <td>$<?= $item['prix'] ?></td>
                    <td><?= $item['quantite'] ?></td>
                    <td>$<?= $item['prix'] * $item['quantite'] ?></td>
                    <td><a href="?remove=<?= $item['cart_id'] ?>">Remove</a></td>
                </tr>
            <?php endforeach; ?>
        </table>
        
        <h2>Total: $<?= $total ?></h2>
        <a href="checkout.php" class="btn">Checkout</a>
    <?php endif; ?>
</div>
</body>
</html>