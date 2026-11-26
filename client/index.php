<?php
session_start();
require_once('../cnx.php');
require_once('../nav.php');

$stmt = $conn->query("SELECT * FROM produits");
$produits = $stmt->fetchAll();
?>

<div class="container">
    <h1>Products</h1>
    <div class="grid">
        <?php foreach($produits as $p): ?>
            <div class="card">
                <h3><?= $p['nom'] ?></h3>
                <p>Price: $<?= $p['prix'] ?></p>
                <p>Stock: <?= $p['stock'] ?></p>
                <?php if($_SESSION['user_id'] ?? false): ?>
                    <form method="POST" action="panier.php">
                        <input type="hidden" name="produit_id" value="<?= $p['id'] ?>">
                        <button type="submit" name="action" value="add">Add to Cart</button>
                    </form>
                <?php else: ?>
                    <p><a href="../auth/login.php">Login to buy</a></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>