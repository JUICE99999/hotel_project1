<?php
session_start();
if (!isset($_SESSION['visitor_id'])) { header('Location: ../auth/visitor_login.php'); exit; }

require_once '../config/db.php';
require_once '../config/Hotel.php';

$hotel = new Hotel();

// Annuler une réservation
if (isset($_GET['cancel'])) {
    $hotel->deleteReservation((int)$_GET['cancel']);
    header('Location: my_reservations.php?msg=cancelled');
    exit;
}

$reservations = $hotel->getReservationsByVisitor($_SESSION['visitor_id']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes réservations — Hôtel</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= filemtime('../assets/css/style.css') ?>">
</head>
<body>

<nav class="navbar">
    <span class="brand">🏨 Hôtel</span>
    <div class="nav-links">
        <a href="index.php">Chambres</a>
        <a href="my_reservations.php" class="active">Mes réservations</a>
        <a href="payment.php">Paiement</a>
        <a href="profile.php">Mon profil</a>
        <a href="../auth/logout.php" class="btn-logout">Déconnexion</a>
    </div>
</nav>

<main class="container">
    <h1>Mes réservations</h1>

    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'cancelled'): ?>
        <div class="alert">
            ✅ Réservation annulée et chambre libérée.
        </div>
    <?php endif; ?>

    <?php if (empty($reservations)): ?>
        <p>
            Vous n'avez aucune réservation pour le moment.
            <a href="index.php">Voir les chambres →</a>
        </p>

    <?php else: ?>
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Chambre</th>
                <th>Type</th>
                <th>Arrivée</th>
                <th>Départ</th>
                <th>Total</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
        <?php foreach ($reservations as $r): ?>
            <tr>
                <td><?= $r['id'] ?></td>

                <td>
                    Chambre <?= htmlspecialchars($r['room_number']) ?>
                </td>

                <td><?= ucfirst($r['room_type']) ?></td>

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

                        <a href="payment.php?reservation_id=<?= $r['id'] ?>&amount=<?= $r['total_price'] ?>"
                           class="btn btn-sm btn-green">
                           Payer
                        </a>

                        <a href="my_reservations.php?cancel=<?= $r['id'] ?>"
                           class="btn btn-sm btn-red"
                           onclick="return confirm('Annuler cette réservation ?')">
                           Annuler
                        </a>

                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <?php endif; ?>
</main>
</body>
</html>
