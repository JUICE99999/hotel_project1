<?php
session_start();
if (!isset($_SESSION['visitor_id'])) { header('Location: ../auth/visitor_login.php'); exit; }

require_once '../config/db.php';
require_once '../config/Hotel.php';

$hotel = new Hotel();
$msg   = '';
$error = '';

$reservationId = (int)($_GET['reservation_id'] ?? 0);
$amount        = (float)($_GET['amount'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $resId  = (int)$_POST['reservation_id'];
    $amt    = (float)$_POST['amount'];
    $method = $_POST['method'];

    $ok = $hotel->addPayment($resId, $amt, $method);
    if ($ok) {
        $msg = '✅ Paiement enregistré ! Votre réservation est maintenant confirmée.';
    } else {
        $error = '❌ Échec du paiement. Veuillez réessayer.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paiement — Hôtel</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=<?= filemtime('../assets/css/style.css') ?>">
``
</head>
<body>

<nav class="navbar">
    <span class="brand">🏨 Hôtel</span>
    <div class="nav-links">
        <a href="index.php">Chambres</a>
        <a href="my_reservations.php">Mes réservations</a>
        <a href="payment.php" class="active">Paiement</a>
        <a href="profile.php">Mon profil</a>
        <a href="../auth/logout.php" class="btn-logout">Déconnexion</a>
    </div>
</nav>

<main class="container">
    <h1>Effectuer le paiement</h1>

    <?php if ($msg): ?>
        <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (!$msg && $reservationId): ?>
    <div class="card" style="max-width:500px">
        <h2>Réservation #<?= $reservationId ?></h2>

        <p>
            <strong>Montant à payer :</strong>
            <?= number_format($amount, 2) ?> D
        </p>

        <form method="POST">
            <input type="hidden" name="reservation_id" value="<?= $reservationId ?>">
            <input type="hidden" name="amount" value="<?= $amount ?>">

            <label>Méthode de paiement</label>
            <select name="method">
                <option value="cash">💵 Espèces</option>
                <option value="card">💳 Carte bancaire</option>
                <option value="online">🌐 Paiement en ligne</option>
            </select>

            <button type="submit" class="btn btn-green">
                Confirmer le paiement
            </button>
        </form>
    </div>

    <?php elseif (!$msg): ?>
        <p>
            Aucune réservation sélectionnée.
            <a href="my_reservations.php">Voir mes réservations →</a>
        </p>

    <?php else: ?>
        <a href="my_reservations.php" class="btn">
            Voir mes réservations →
        </a>
    <?php endif; ?>

</main>
</body>
</html>