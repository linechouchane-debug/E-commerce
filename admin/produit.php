<?php
session_start();
require_once('../cnx.php');
require_once('../nav.php');

if(($_SESSION['user_role'] ?? null) != 'admin') exit;

// DELETE
if($_GET['delete'] ?? false) {
    $conn->prepare("DELETE FROM produits WHERE id = ?")->execute([$_GET['delete']]);
}

// ADD/EDIT
if($_POST) {
    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $stock = $_POST['stock'];
    
    if($_POST['id'] ?? false) {
        $conn->prepare("UPDATE produits SET nom = ?, prix = ?, stock = ? WHERE id = ?")->execute([$nom, $prix, $stock, $_POST['id']]);
    } else {
        $conn->prepare("INSERT INTO produits (nom, prix, stock, image) VALUES (?, ?, ?, 'default.jpg')")->execute([$nom, $prix, $stock]);
    }
}

$produits = $conn->query("SELECT * FROM produits")->fetchAll();
?>

<div class="container">
    <h1>Manage Products</h1>
    
    <form method="POST" style="border:1px solid #ddd; padding:20px; margin-bottom:20px;">
        <input type="text" name="nom" placeholder="Product name" required>
        <input type="number" step="0.01" name="prix" placeholder="Price" required>
        <input type="number" name="stock" placeholder="Stock" required>
        <button type="submit">Add Product</button>
    </form>
    
    <table border="1" style="width:100%;">
        <tr>
            <th>Name</th>
            <th>Price</th>
            <th>Stock</th>
            <th>Action</th>
        </tr>
        <?php foreach($produits as $p): ?>
            <tr>
                <td><?= $p['nom'] ?></td>
                <td>$<?= $p['prix'] ?></td>
                <td><?= $p['stock'] ?></td>
                <td>
                    <a href="?delete=<?= $p['id'] ?>" onclick="return confirm('Delete?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>