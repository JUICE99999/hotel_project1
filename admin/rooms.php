<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header('Location: ../auth/admin_login.php');
    exit;
}
require_once '../config/db.php';
require_once '../config/Hotel.php';

$hotel = new Hotel();
$msg   = '';

function uploadImage(string $key, string $folder): ?string {
    if (empty($_FILES[$key]['name'])) return null;
    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $file    = $_FILES[$key];
    if (!in_array($file['type'], $allowed)) return null;
    if ($file['size'] > 3 * 1024 * 1024)   return null;
    $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('img_', true) . '.' . $ext;
    $dest     = __DIR__ . '/../assets/images/' . $folder . '/' . $filename;
    if (!is_dir(dirname($dest))) mkdir(dirname($dest), 0755, true);
    return move_uploaded_file($file['tmp_name'], $dest) ? $filename : null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $image = uploadImage('image', 'rooms');
        $ok = $hotel->addRoom(trim($_POST['number']), $_POST['type'], (float)$_POST['price'], trim($_POST['description']), $image);
        $msg = $ok ? '✅ Chambre ajoutée avec succès.' : "❌ Échec de l'ajout.";
    }
    if ($_POST['action'] === 'edit') {
        $image = uploadImage('image', 'rooms');
        $ok = $hotel->updateRoom((int)$_POST['id'], trim($_POST['number']), $_POST['type'], (float)$_POST['price'], $_POST['status'], trim($_POST['description']), $image);
        $msg = $ok ? '✅ Chambre mise à jour.' : '❌ Échec de la mise à jour.';
    }
}

if (isset($_GET['delete'])) {
    $hotel->deleteRoom((int)$_GET['delete']);
    header('Location: rooms.php?msg=supprime');
    exit;
}

$rooms    = $hotel->getAllRooms();
$editRoom = null;
if (isset($_GET['edit'])) {
    $editRoom = $hotel->getRoomById((int)$_GET['edit']);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Chambres — Admin Hôtel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .upload-preview { margin-top: .5rem; }
        .upload-preview img { width: 80px; height: 60px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd; }
        .room-thumb { width: 54px; height: 40px; object-fit: cover; border-radius: 4px; vertical-align: middle; }
    </style>
</head>
<body>
<nav class="navbar">
    <span class="brand">🏨 Admin Hôtel</span>
    <div class="nav-links">
        <a href="dashboard.php">Tableau de bord</a>
        <a href="rooms.php" class="active">Chambres</a>
        <a href="visitors.php">Visiteurs</a>
        <a href="services.php">Services</a>
        <a href="admins.php">Administrateurs</a>
        <a href="../auth/logout.php" class="btn-logout">Déconnexion</a>
    </div>
</nav>
<main class="container">
    <h1>Gestion des chambres</h1>

    <?php if ($msg): ?><div class="alert"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'supprime'): ?><div class="alert">✅ Chambre supprimée.</div><?php endif; ?>

    <div class="card">
        <h2><?= $editRoom ? 'Modifier la chambre' : 'Ajouter une chambre' ?></h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?= $editRoom ? 'edit' : 'add' ?>">
            <?php if ($editRoom): ?><input type="hidden" name="id" value="<?= $editRoom['id'] ?>"><?php endif; ?>

            <div class="form-row">
                <div>
                    <label>Numéro</label>
                    <input type="text" name="number" required value="<?= htmlspecialchars($editRoom['number'] ?? '') ?>">
                </div>
                <div>
                    <label>Type</label>
                    <select name="type">
                        <?php foreach (['single','double','suite'] as $t): ?>
                            <option value="<?= $t ?>" <?= ($editRoom['type'] ?? '') === $t ? 'selected' : '' ?>><?= ucfirst($t) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label>Prix / nuit (D)</label>
                    <input type="number" step="0.01" name="price" required value="<?= htmlspecialchars($editRoom['price'] ?? '') ?>">
                </div>
                <?php if ($editRoom): ?>
                <div>
                    <label>Statut</label>
                    <select name="status">
                        <?php foreach (['available','reserved','maintenance'] as $s): ?>
                            <option value="<?= $s ?>" <?= $editRoom['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
            </div>

            <label>Description</label>
            <textarea name="description"><?= htmlspecialchars($editRoom['description'] ?? '') ?></textarea>

            <label>Photo de la chambre <?= $editRoom ? "(laisser vide pour garder l'actuelle)" : '' ?></label>
            <input type="file" name="image" accept="image/*" <?= $editRoom ? '' : 'required' ?> onchange="previewImg(this)">
            <div class="upload-preview" id="preview">
                <?php if ($editRoom && !empty($editRoom['image'])): ?>
                    <img src="../assets/images/rooms/<?= htmlspecialchars($editRoom['image']) ?>" alt="Photo actuelle">
                    <small style="display:block;color:#888;margin-top:.3rem;">Photo actuelle</small>
                <?php endif; ?>
            </div>

            <button type="submit"><?= $editRoom ? 'Enregistrer' : 'Ajouter' ?></button>
            <?php if ($editRoom): ?><a href="rooms.php" class="btn btn-secondary">Annuler</a><?php endif; ?>
        </form>
    </div>

    <table class="data-table">
        <thead>
            <tr><th>Photo</th><th>#</th><th>Numéro</th><th>Type</th><th>Prix</th><th>Statut</th><th>Description</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($rooms as $r): ?>
            <tr>
                <td>
                    <?php if (!empty($r['image'])): ?>
                        <img class="room-thumb" src="../assets/images/rooms/<?= htmlspecialchars($r['image']) ?>" alt="">
                    <?php else: ?><span style="color:#ccc;font-size:.8rem;">—</span><?php endif; ?>
                </td>
                <td><?= $r['id'] ?></td>
                <td><?= htmlspecialchars($r['number']) ?></td>
                <td><?= ucfirst($r['type']) ?></td>
                <td><?= number_format($r['price'], 2) ?> D</td>
                <td><span class="badge badge-<?= $r['status'] ?>"><?= ucfirst($r['status']) ?></span></td>
                <td><?= htmlspecialchars($r['description']) ?></td>
                <td>
                    <a href="rooms.php?edit=<?= $r['id'] ?>" class="btn btn-sm btn-blue">Modifier</a>
                    <a href="rooms.php?delete=<?= $r['id'] ?>" class="btn btn-sm btn-red"
                       onclick="return confirm('Supprimer la chambre <?= htmlspecialchars($r['number']) ?> ?')">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</main>
<script>
function previewImg(input) {
    const preview = document.getElementById('preview');
    preview.innerHTML = '';
    if (input.files && input.files[0]) {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(input.files[0]);
        preview.appendChild(img);
    }
}
</script>
</body>
</html>