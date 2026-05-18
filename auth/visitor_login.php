<?php
session_start();
require_once '../config/db.php';
require_once '../config/Hotel.php';

$hotel = new Hotel();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $visitor = $hotel->getVisitorByEmail($email);

    if ($visitor && $password === $visitor['password']) {
        $_SESSION['visitor_id']   = $visitor['id'];
        $_SESSION['visitor_name'] = $visitor['name'];
        header('Location: ../visitor/index.php');
        exit;
    } else {
        $error = 'Email ou mot de passe incorrect.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Visiteur — Hôtel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-page">
<div class="auth-card">
    <h2>Connexion Visiteur</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Email</label>
        <input type="email" name="email" required placeholder="john@example.com">

        <label>Mot de passe</label>
        <input type="password" name="password" required placeholder="••••••••">

        <button type="submit">Se connecter</button>
    </form>

    <p>Pas de compte ? <a href="visitor_register.php">Inscrivez-vous ici</a></p>
    <p><a href="admin_login.php">Connexion admin →</a></p>
</div>
</body>
</html>