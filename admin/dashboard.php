<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../auth/admin_login.php');
    exit;
}
require_once '../config/db.php';
require_once '../config/Hotel.php';

$hotel = new Hotel();
$stats = $hotel->getDashboardStats();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Tableau de bord Admin — Hôtel</title>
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
        <a href="admins.php">Administrateurs</a>
        <a href="../auth/logout.php" class="btn-logout">Déconnexion</a>
    </div>
</nav>

<main class="container">
    <h1>Bienvenue, <?= htmlspecialchars($_SESSION['admin_name']) ?></h1>

    <div class="stats-grid">
        <div class="stat-card">
            <h3><?= $stats['total_rooms'] ?></h3>
            <p>Nombre total de chambres</p>
        </div>
        <div class="stat-card green">
            <h3><?= $stats['available_rooms'] ?></h3>
            <p>Chambres disponibles</p>
        </div>
        <div class="stat-card blue">
            <h3><?= $stats['total_visitors'] ?></h3>
            <p>Visiteurs inscrits</p>
        </div>
        <div class="stat-card orange">
            <h3><?= $stats['total_reservations'] ?></h3>
            <p>Total des réservations</p>
        </div>
        <div class="stat-card red">
            <h3><?= $stats['pending_reservations'] ?></h3>
            <p>Réservations en attente</p>
        </div>
        <div class="stat-card purple">
            <h3><?= number_format($stats['total_revenue'], 2) ?> D</h3>
            <p>Revenu total</p>
        </div>
    </div>

    <h2>Réservations récentes</h2>
    <?php $reservations = $hotel->getAllReservations(); ?>

    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Visiteur</th>
                <th>Chambre</th>
                <th>Arrivée</th>
                <th>Départ</th>
                <th>Total</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach (array_slice($reservations, 0, 10) as $r): ?>
            <tr>
                <td><?= $r['id'] ?></td>
                <td><?= htmlspecialchars($r['visitor_name']) ?></td>
                <td><?= htmlspecialchars($r['room_number']) ?> (<?= $r['room_type'] ?>)</td>
                <td><?= $r['check_in'] ?></td>
                <td><?= $r['check_out'] ?></td>
                <td><?= number_format($r['total_price'], 2) ?> D</td>
                <td>
                    <span class="badge badge-<?= $r['status'] ?>">
                        <?= ucfirst($r['status']) ?>
                    </span>
                </td>
                <td>
                    <?php if ($r['status'] === 'pending'): ?>
                        <a href="?confirm=<?= $r['id'] ?>" class="btn btn-sm btn-green">Confirmer</a>
                        <a href="?cancel=<?= $r['id'] ?>" class="btn btn-sm btn-red">Annuler</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

</main>
</body>
</html>

<?php
// Gestion des actions
if (isset($_GET['confirm'])) {
    $hotel->updateReservationStatus((int)$_GET['confirm'], 'confirmed');
    header('Location: dashboard.php');
    exit;
}
if (isset($_GET['cancel'])) {
    $hotel->deleteReservation((int)$_GET['cancel']);
    header('Location: dashboard.php');
    exit;
}
?>
``