<?php
session_start();
if (!isset($_SESSION['admin_id'])) { 
    header('Location: ../auth/admin_login.php'); 
    exit; 
}
require_once '../config/db.php';
require_once '../config/Hotel.php';

$hotel = new Hotel();
$msg = '';

// AJOUT ADMIN
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ok = $hotel->addAdmin(trim($_POST['name']), trim($_POST['email']), $_POST['password']);
    $msg = $ok ? '✅ Administrateur ajouté.' : '❌ Échec (email déjà utilisé).';
}

// SUPPRIMER ADMIN
if (isset($_GET['delete']) && (int)$_GET['delete'] !== $_SESSION['admin_id']) {
    $hotel->deleteAdmin((int)$_GET['delete']);
    header('Location: admins.php?msg=supprime');
    exit;
}

$admins = $hotel->getAllAdmins();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administrateurs — Admin Hôtel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <span class="brand">🏨 Admin Hôtel</span>

    <div class="nav-links">
        <a href="dashboard.php">Tableau de bord</a>
        <a href="rooms.php">Chambres</a>
        <a href="visitors.php">Visiteurs</a>
        <a href="services.php">Services</a>
        <a href="admins.php" class="active">Administrateurs</a>
        <a href="../auth/logout.php" class="btn-logout">Déconnexion</a>
    </div>
</nav>

<main class="container">
    <h1>Gestion des administrateurs</h1>

    <?php if ($msg): ?>
        <div class="alert"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'supprime'): ?>
        <div class="alert">✅ Administrateur supprimé.</div>
    <?php endif; ?>

    <!-- FORM -->
    <div class="card">
        <h2>Ajouter un administrateur</h2>

        <form method="POST">
            <div class="form-row">
                <div>
                    <label>Nom</label>
                    <input type="text" name="name" required>
                </div>

                <div>
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>

                <div>
                    <label>Mot de passe</label>
                    <input type="password" name="password" required>
                </div>
            </div>

            <button type="submit">Ajouter</button>
        </form>
    </div>

    <!-- TABLE -->
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Créé le</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($admins as $a): ?>
            <tr>
                <td><?= $a['id'] ?></td>
                <td><?= htmlspecialchars($a['name']) ?></td>
                <td><?= htmlspecialchars($a['email']) ?></td>
                <td><?= $a['created_at'] ?></td>
                <td>
                    <?php if ($a['id'] != $_SESSION['admin_id']): ?>
                        <a href="admins.php?delete=<?= $a['id'] ?>" 
                           class="btn btn-sm btn-red"
                           onclick="return confirm('Supprimer cet administrateur ?')">
                            Supprimer
                        </a>
                    <?php else: ?>
                        <span class="badge">Vous</span>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

</main>
</body>
</html>