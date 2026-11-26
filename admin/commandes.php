<?php
session_start();
require_once('../cnx.php');
require_once('../nav.php');

if(($_SESSION['user_role'] ?? null) != 'admin') exit;

$commandes = $conn->query("SELECT c.*, u.nom, u.email FROM commandes c JOIN users u ON c.user_id = u.id ORDER BY c.id DESC")->fetchAll();
?>

<div class="container">
    <h1>Orders</h1>
    
    <table border="1" style="width:100%;">
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Email</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
        <?php foreach($commandes as $c): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= $c['nom'] ?></td>
                <td><?= $c['email'] ?></td>
                <td>$<?= $c['total'] ?></td>
                <td><?= $c['status'] ?></td>
                <td><?= $c['created_at'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
</body>
</html>