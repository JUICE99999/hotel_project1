<?php
session_start();
if (!isset($_SESSION['admin_id'])) { 
    header('Location: ../auth/admin_login.php'); 
    exit; 
}
require_once '../config/db.php';
require_once '../config/Hotel.php';

$hotel = new Hotel();

// Supprimer un visiteur
if (isset($_GET['delete'])) {
    $hotel->deleteVisitor((int)$_GET['delete']);
    header('Location: visitors.php?msg=supprime');
    exit;
}

$visitors = $hotel->getAllVisitors();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Visiteurs — Admin Hôtel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <span class="brand">🏨 Admin Hôtel</span>

    <div class="nav-links">
        <a href="dashboard.php">Tableau de bord</a>
        <a href="rooms.php">Chambres</a>
        <a href="visitors.php" class="active">Visiteurs</a>
        <a href="services.php">Services</a>
        <a href="admins.php">Administrateurs</a>
        <a href="../auth/logout.php" class="btn-logout">Déconnexion</a>
    </div>
</nav>

<main class="container">
    <h1>Visiteurs enregistrés</h1>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'supprime'): ?>
        <div class="alert">✅ Visiteur supprimé.</div>
    <?php endif; ?>

    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Inscrit le</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($visitors as $v): ?>
            <tr>
                <td><?= $v['id'] ?></td>
                <td><?= htmlspecialchars($v['name']) ?></td>
                <td><?= htmlspecialchars($v['email']) ?></td>
                <td><?= htmlspecialchars($v['phone'] ?? '—') ?></td>
                <td><?= $v['created_at'] ?></td>
                <td>
                    <a href="visitors.php?delete=<?= $v['id'] ?>" 
                       class="btn btn-sm btn-red"
                       onclick="return confirm('Supprimer le visiteur <?= htmlspecialchars($v['name']) ?> ?')">
                        Supprimer
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

</main>
</body>
</html>
