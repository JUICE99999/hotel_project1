<?php
session_start();
if (isset($_SESSION['admin_id']))   { header('Location: admin/dashboard.php'); exit; }
if (isset($_SESSION['visitor_id'])) { header('Location: visitor/index.php');  exit; }

require_once 'config/db.php';
require_once 'config/Hotel.php';

$hotel    = new Hotel();
$rooms    = $hotel->getAvailableRooms();
$services = $hotel->getAllServices();

$roomImages = ['room1.jpg', 'room2.jpg', 'room3.jpg'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hôtel — Chambres & Services</title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime('assets/css/style.css') ?>">
</head>
<body style="margin:0; background:transparent;">

<!-- VIDEO -->
<video class="bg-video" autoplay muted loop playsinline>
    <source src="assets/images/hotel/video.mp4" type="video/mp4">
</video>

<!-- NAVBAR -->
<nav class="navbar">
    <span class="brand">🏨 Hôtel</span>
    <div class="nav-links">
        <a href="public.php" class="active">Accueil</a>
        <a href="auth/visitor_login.php"    class="btn btn-green" style="margin-top:0; padding:.3rem .9rem;">Connexion</a>
        <a href="auth/visitor_register.php" class="btn btn-blue"  style="margin-top:0; padding:.3rem .9rem;">S'inscrire</a>
    </div>
</nav>

<!-- ROOMS -->
<div style="max-width:1100px; margin:3rem auto; padding:0 1.5rem;">
    <h2 style="color:white; font-size:1.7rem; margin-bottom:.4rem; text-shadow:0 2px 10px rgba(0,0,0,.5);">🛏️ Chambres disponibles</h2>
    <p style="color:#b0d4f1; margin-bottom:2rem;"><?= count($rooms) ?> chambre<?= count($rooms) !== 1 ? 's' : '' ?> disponible<?= count($rooms) !== 1 ? 's' : '' ?> en ce moment</p>

    <div class="rooms-grid">
        <?php foreach ($rooms as $i => $room): ?>
        <div style="background:rgba(255,255,255,0.13); backdrop-filter:blur(12px); border:1px solid rgba(255,255,255,0.22); border-radius:14px; overflow:hidden; display:flex; flex-direction:column; box-shadow:0 4px 24px rgba(0,0,0,.2); transition:transform .2s;" onmouseover="this.style.transform='translateY(-5px)'" onmouseout="this.style.transform='none'">
            <img src="assets/images/rooms/<?= $roomImages[$i % count($roomImages)] ?>" alt="Chambre <?= htmlspecialchars($room['number']) ?>" style="width:100%; height:190px; object-fit:cover;">
            <div style="padding:1.2rem 1.4rem 1.4rem; flex:1; display:flex; flex-direction:column;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:.5rem;">
                    <span style="font-weight:700; font-size:1.05rem; color:white;">Chambre <?= htmlspecialchars($room['number']) ?></span>
                    <span style="background:rgba(255,255,255,0.2); color:white; font-size:.75rem; font-weight:600; padding:.2rem .6rem; border-radius:20px;"><?= ucfirst($room['type']) ?></span>
                </div>
                <p style="color:rgba(255,255,255,0.82); font-size:.88rem; flex:1; margin-bottom:.8rem;"><?= htmlspecialchars($room['description']) ?></p>
                <div style="font-size:1.2rem; font-weight:700; color:#6effa0; margin-bottom:1rem;"><?= number_format($room['price'], 2) ?> D / nuit</div>
                <a href="auth/visitor_login.php" style="display:block; text-align:center; background:white; color:#1a1a2e; padding:.65rem; border-radius:8px; text-decoration:none; font-weight:700; font-size:.9rem;">Réserver →</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<?php if (!empty($services)): ?>
<div style="max-width:1100px; margin:3rem auto; padding:0 1.5rem;">
    
    <h2 style="color:white; font-size:1.7rem; margin-bottom:.4rem; text-shadow:0 2px 10px rgba(0,0,0,.5);">
        ✨ Nos services
    </h2>

    <p style="color:#b0d4f1; margin-bottom:2rem;">
        Des services pensés pour votre confort
    </p>

    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(220px,1fr)); gap:1.2rem;">
        
        <?php foreach ($services as $s): ?>
        <?php
        $icon = "🛠️"; 

        $name = strtolower($s['name']);

        if (strpos($name, 'taxi') !== false || strpos($name, 'airport') !== false) $icon = "🚖";
        elseif (strpos($name, 'petit déjeuner') !== false || strpos($name, 'food') !== false) $icon = "🍽️";
        elseif (strpos($name, 'blanch') !== false || strpos($name, 'clean') !== false) $icon = "🧺";
        elseif (strpos($name, 'spa') !== false) $icon = "💆";
        elseif (strpos($name, 'pool') !== false) $icon = "🏊";
        elseif (strpos($name, 'wifi') !== false) $icon = "📶";
        elseif (strpos($name, 'parking') !== false) $icon = "🚗";
        ?>

        <div style="
            background:rgba(255,255,255,0.13);
            backdrop-filter:blur(10px);
            border:1px solid rgba(255,255,255,0.2);
            border-radius:12px;
            padding:1.4rem;
            text-align:center;
            transition:transform .2s;
        "
        onmouseover="this.style.transform='translateY(-5px)'"
        onmouseout="this.style.transform='none'">

            <!-- ICON -->
            <div style="font-size:2rem; margin-bottom:.6rem;">
                <?= $icon ?>
            </div>

            <!-- NAME -->
            <div style="font-weight:700; color:white; margin-bottom:.4rem;">
                <?= htmlspecialchars($s['name']) ?>
            </div>

            <!-- DESC -->
            <div style="font-size:.88rem; color:rgba(255,255,255,0.75); margin-bottom:.8rem;">
                <?= htmlspecialchars($s['description']) ?>
            </div>

            <!-- PRICE -->
            <div style="font-weight:700; color:#ffd97d;">
                <?= number_format($s['price'], 2) ?> D
            </div>

        </div>

        <?php endforeach; ?>

    </div>
</div>
<?php endif; ?>

<!-- CTA BANNER -->
<div style="background:rgba(15,52,96,0.75); backdrop-filter:blur(8px); color:white; text-align:center; padding:4rem 1.5rem; margin-top:3rem;">
    <h2 style="font-size:2rem; margin-bottom:.8rem;">Prêt à réserver votre séjour ?</h2>
    <p style="color:#b0c4de; margin-bottom:1.8rem;">Créez un compte gratuitement et réservez votre chambre en quelques clics.</p>
    <div style="display:flex; gap:1rem; justify-content:center; flex-wrap:wrap;">
        <a href="auth/visitor_register.php" class="btn btn-green" style="margin-top:0;">S'inscrire gratuitement</a>
        <a href="auth/visitor_login.php"    class="btn btn-blue"  style="margin-top:0;">J'ai déjà un compte</a>
    </div>
</div>

<footer style="text-align:center; padding:1.5rem; background:rgba(26,26,46,0.92); color:#888; font-size:.85rem;">
    &copy; <?= date('Y') ?> 
</footer>

</body>
</html>