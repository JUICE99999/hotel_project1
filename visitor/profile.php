<?php
session_start();
if (!isset($_SESSION['visitor_id'])) {
    header('Location: ../auth/visitor_login.php');
    exit;
}
require_once '../config/db.php';
require_once '../config/Hotel.php';

$hotel   = new Hotel();
$visitor = $hotel->getVisitorById($_SESSION['visitor_id']);
$msg     = '';
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $phone = trim($_POST['phone']);

    if (empty($name)) {
        $error = '❌ Le nom ne peut pas être vide.';
    } else {
        $ok = $hotel->updateVisitor($_SESSION['visitor_id'], $name, $phone);
        if ($ok) {
            $_SESSION['visitor_name'] = $name;
            $visitor = $hotel->getVisitorById($_SESSION['visitor_id']);
            $msg = '✅ Profil mis à jour avec succès.';
        } else {
            $error = '❌ Échec de la mise à jour.';
        }
    }
}

$reservations = $hotel->getReservationsByVisitor($_SESSION['visitor_id']);
$total_spent  = array_sum(array_column(
    array_filter($reservations, fn($r) => $r['status'] === 'confirmed'),
    'total_price'
));
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil — Hôtel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .profile-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 1.5rem;
            margin-top: 2rem;
        }
        @media (max-width: 700px) {
            .profile-grid { grid-template-columns: 1fr; }
        }
        .profile-avatar {
            width: 80px; height: 80px;
            border-radius: 50%;
            background: #1a1a2e;
            color: white;
            font-size: 2rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
        }
        .stat-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-bottom: 1.5rem;
        }
        .stat-box {
            background: #f8f9fa;
            border-radius: 8px;
            padding: .9rem 1rem;
            text-align: center;
        }
        .stat-box .val { font-size: 1.5rem; font-weight: 700; color: #1a1a2e; }
        .stat-box .lbl { font-size: .78rem; color: #888; margin-top: .2rem; }
        .profile-email {
            background: #f0f2f5;
            border-radius: 6px;
            padding: .6rem .9rem;
            font-size: .95rem;
            color: #555;
            margin-bottom: .3rem;
        }
        .member-since {
            font-size: .82rem;
            color: #aaa;
            margin-top: .5rem;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <span class="brand">🏨 Hôtel</span>
    <div class="nav-links">
        <a href="index.php">Chambres</a>
        <a href="my_reservations.php">Mes réservations</a>
        <a href="payment.php">Paiement</a>
        <a href="profile.php" class="active">Mon profil</a>
        <a href="../auth/logout.php" class="btn-logout">Déconnexion</a>
    </div>
</nav>

<main class="container">
    <h1>Mon profil</h1>

    <?php if ($msg): ?>
        <div class="alert"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="profile-grid">

        <!-- LEFT: info card -->
        <div class="card" style="text-align:center;">
            <div class="profile-avatar" style="margin: 0 auto 1rem;">
                <?= strtoupper(mb_substr($visitor['name'], 0, 1)) ?>
            </div>
            <h2 style="font-size:1.2rem; margin-bottom:.3rem;"><?= htmlspecialchars($visitor['name']) ?></h2>
            <p style="color:#888; font-size:.9rem; margin-bottom:1rem;"><?= htmlspecialchars($visitor['email']) ?></p>

            <div class="stat-row">
                <div class="stat-box">
                    <div class="val"><?= count($reservations) ?></div>
                    <div class="lbl">Réservations</div>
                </div>
                <div class="stat-box">
                    <div class="val"><?= count(array_filter($reservations, fn($r) => $r['status'] === 'confirmed')) ?></div>
                    <div class="lbl">Confirmées</div>
                </div>
                <div class="stat-box">
                    <div class="val"><?= number_format($total_spent, 0) ?>D</div>
                    <div class="lbl">Dépensé</div>
                </div>
            </div>

            <p class="member-since">
                Membre depuis le <?= date('d/m/Y', strtotime($visitor['created_at'])) ?>
            </p>
        </div>

        <!-- RIGHT: edit form -->
        <div class="card">
            <h2 style="margin-bottom:1.2rem;">Modifier mes informations</h2>

            <form method="POST">
                <label>Nom complet</label>
                <input type="text" name="name" required
                    value="<?= htmlspecialchars($visitor['name']) ?>">

                <label>Téléphone</label>
                <input type="text" name="phone"
                    value="<?= htmlspecialchars($visitor['phone'] ?? '') ?>">

                <label>Email <span style="font-weight:400; color:#aaa;">(non modifiable)</span></label>
                <div class="profile-email"><?= htmlspecialchars($visitor['email']) ?></div>

                <button type="submit" class="btn btn-green">Enregistrer les modifications</button>
            </form>
        </div>

    </div>
</main>
</body>
</html>