<?php
session_start();
require_once('../cnx.php');

$error = '';
if($_POST) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $nom = $_POST['nom'];
    
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    
    if($stmt->fetch()) {
        $error = "Email already exists!";
    } else if(strlen($password) < 6) {
        $error = "Password min 6 chars!";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (email, password, nom) VALUES (?, ?, ?)");
        $stmt->execute([$email, $hashed, $nom]);
        
        $_SESSION['user_id'] = $conn->lastInsertId();
        $_SESSION['user_nom'] = $nom;
        $_SESSION['user_role'] = 'client';
        
        header('Location: ../client/index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Register</title><link rel="stylesheet" href="../style.css"></head>
<body>
<div class="container">
    <?php if($error): ?><p style="color:red;"><?= $error ?></p><?php endif; ?>
    <form method="POST">
        <input type="text" name="nom" placeholder="Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password (min 6)" required>
        <button type="submit">Register</button>
    </form>
    <p><a href="login.php">Have account? Login</a></p>
</div>
</body>
</html>