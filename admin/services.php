<?php
session_start();
if (!isset($_SESSION['admin_id'])) { header('Location: ../auth/admin_login.php'); exit; }
require_once '../config/db.php';
require_once '../config/Hotel.php';

$hotel = new Hotel();
$msg   = '';

function uploadServiceImage(string $key): ?string {
    if (empty($_FILES[$key]['name'])) return null;
    $allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    $file    = $_FILES[$key];
    if (!in_array($file['type'], $allowed)) return null;
    if ($file['size'] > 3 * 1024 * 1024)   return null;
    $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('svc_', true) . '.' . $ext;
    $dest     = __DIR__ . '/../assets/images/services/' . $filename;
    if (!is_dir(dirname($dest))) mkdir(dirname($dest), 0755, true);
    return move_uploaded_file($file['tmp_name'], $dest) ? $filename : null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $image = uploadServiceImage('image');
        $ok = $hotel->addService(trim($_POST['name']), trim($_POST['description']), (float)$_POST['price'], $image);
        $msg = $ok ? '✅ Service ajouté.' : "❌ Échec de l'ajout.";
    }
    if ($_POST['action'] === 'edit') {
        $image = uploadServiceImage('image');
        $ok = $hotel->updateService((int)$_POST['id'], trim($_POST['name']), trim($_POST['description']), (float)$_POST['price'], $image);
        $msg = $ok ? '✅ Service mis à jour.' : '❌ Échec de la mise à jour.';
    }
}
if (isset($_GET['delete'])) {
    $hotel->deleteService((int)$_GET['delete']);
    header('Location: services.php?msg=supprime');
    exit;
}

$services = $hotel->getAllServices();
$editSvc  = null;
if (isset($_GET['edit'])) {
    foreach ($services as $s) {
        if ($s['id'] == $_GET['edit']) { $editSvc = $s; break; }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Services — Admin Hôtel</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .upload-preview { margin-top: .5rem; }
        .upload-preview img { width: 80px; height: 60px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd; }
        .svc-thumb { width: 54px; height: 40px; object-fit: cover; border-radius: 4px; vertical-align: middle; }
    </style>
</head>
<body>
<nav class="navbar">
    <span class="brand">🏨 Admin Hôtel</span>
    <div class="nav-links">
        <a href="dashboard.php">Tableau de bord</a>
        <a href="rooms.php">Chambres</a>
        <a href="visitors.php">Visiteurs</a>
        <a href="services.php" class="active">Services</a>
        <a href="admins.php">Administrateurs</a>
        <a href="../auth/logout.php" class="btn-logout">Déconnexion</a>
    </div>
</nav>
<main class="container">
    <h1>Gestion des services</h1>

    <?php if ($msg): ?><div class="alert"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
    <?php if (isset($_GET['msg']) && $_GET['msg'] === 'supprime'): ?><div class="alert">✅ Service supprimé.</div><?php endif; ?>

    <div class="card">
        <h2><?= $editSvc ? 'Modifier le service' : 'Ajouter un service' ?></h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="action" value="<?= $editSvc ? 'edit' : 'add' ?>">
            <?php if ($editSvc): ?><input type="hidden" name="id" value="<?= $editSvc['id'] ?>"><?php endif; ?>

            <div class="form-row">
                <div>
                    <label>Nom du service</label>
                    <input type="text" name="name" required value="<?= htmlspecialchars($editSvc['name'] ?? '') ?>">
                </div>
                <div>
                    <label>Prix (D)</label>
                    <input type="number" step="0.01" name="price" required value="<?= htmlspecialchars($editSvc['price'] ?? '') ?>">
                </div>
            </div>

            <label>Description</label>
            <textarea name="description" rows="2"><?= htmlspecialchars($editSvc['description'] ?? '') ?></textarea>

            <label>Image du service <?= $editSvc ? "(laisser vide pour garder l'actuelle)" : '' ?></label>
            <input type="file" name="image" accept="image/*" <?= $editSvc ? '' : 'required' ?> onchange="previewImg(this)">
            <div class="upload-preview" id="preview">
                <?php if ($editSvc && !empty($editSvc['image'])): ?>
                    <img src="../assets/images/services/<?= htmlspecialchars($editSvc['image']) ?>" alt="Image actuelle">
                    <small style="display:block;color:#888;margin-top:.3rem;">Image actuelle</small>
                <?php endif; ?>
            </div>

            <button type="submit"><?= $editSvc ? 'Enregistrer les modifications' : 'Ajouter le service' ?></button>
            <?php if ($editSvc): ?><a href="services.php" class="btn btn-secondary">Annuler</a><?php endif; ?>
        </form>
    </div>

    <table class="data-table">
        <thead>
            <tr><th>Image</th><th>#</th><th>Nom</th><th>Description</th><th>Prix</th><th>Actions</th></tr>
        </thead>
        <tbody>
        <?php foreach ($services as $s): ?>
            <tr>
                <td>
                    <?php if (!empty($s['image'])): ?>
                        <img class="svc-thumb" src="../assets/images/services/<?= htmlspecialchars($s['image']) ?>" alt="">
                    <?php else: ?><span style="color:#ccc;font-size:.8rem;">—</span><?php endif; ?>
                </td>
                <td><?= $s['id'] ?></td>
                <td><?= htmlspecialchars($s['name']) ?></td>
                <td><?= htmlspecialchars($s['description']) ?></td>
                <td><?= number_format($s['price'], 2) ?> D</td>
                <td>
                    <a href="services.php?edit=<?= $s['id'] ?>" class="btn btn-sm btn-blue">Modifier</a>
                    <a href="services.php?delete=<?= $s['id'] ?>" class="btn btn-sm btn-red"
                       onclick="return confirm('Supprimer ce service ?')">Supprimer</a>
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