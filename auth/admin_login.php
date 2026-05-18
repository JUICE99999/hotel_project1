<?php
session_start();
require_once '../config/db.php';
require_once '../config/Hotel.php';

$hotel = new Hotel();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $admin = $hotel->getAdminByEmail($email);

    if ($admin && $password === $admin['password']) {
        $_SESSION['admin_id']   = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        header('Location: ../admin/dashboard.php');
        exit;
    } else {
        $error = 'Identifiants administrateur invalides.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Administrateur — Hôtel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-page">
<div class="auth-card">
    <h2>Connexion Admin</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Email</label>
        <input type="email" name="email" required placeholder="admin@hotel.com">

        <label>Mot de passe</label>
        <input type="password" name="password" required placeholder="••••••••">

        <button type="submit">Se connecter</button>
    </form>

    <p><a href="visitor_login.php">← Connexion visiteur</a></p>
</div>
</body>
</html>