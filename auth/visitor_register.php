<?php
session_start();
require_once '../config/db.php';
require_once '../config/Hotel.php';

$hotel = new Hotel();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if (!$name || !$email || !$password) {
        $error = 'Tous les champs sont obligatoires.';
    } elseif ($password !== $confirm) {
        $error = 'Les mots de passe ne correspondent pas.';
    } elseif ($hotel->getVisitorByEmail($email)) {
        $error = 'Cet email est déjà utilisé.';
    } else {
        if ($hotel->registerVisitor($name, $email, $phone, $password)) {
            $success = 'Compte créé ! Vous pouvez maintenant vous connecter.';
        } else {
            $error = 'Échec de l\'inscription. Veuillez réessayer.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription — Hôtel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-page">
<div class="auth-card">
    <h2>Créer un compte</h2>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST">
        <label>Nom complet</label>
        <input type="text" name="name" required placeholder="Foulen">

        <label>Email</label>
        <input type="email" name="email" required placeholder="foulen@hotel.com">

        <label>Téléphone</label>
        <input type="text" name="phone" placeholder="+216 xx xxx xxx">

        <label>Mot de passe</label>
        <input type="password" name="password" required placeholder="••••••••">

        <label>Confirmer le mot de passe</label>
        <input type="password" name="confirm_password" required placeholder="••••••••">

        <button type="submit">S'inscrire</button>
    </form>

    <p>Vous avez déjà un compte ? <a href="visitor_login.php">Se connecter</a></p>
</div>
</body>
</html>
