<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin – <?= htmlspecialchars($titre ?? '') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="public/css/style.css" rel="stylesheet">
</head>
<body>
<div class="d-flex">
    <nav class="bg-dark text-white p-3" style="width:230px; min-height:100vh">
        <h5 class="mb-4">Back Office</h5>
        <ul class="nav flex-column">
            <li class="nav-item"><a class="nav-link text-white" href="index.php?controller=admin&action=dashboard">Tableau de bord</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="index.php?controller=categorie&action=liste">Catégories</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="index.php?controller=produit&action=liste">Produits</a></li>
            <li class="nav-item"><a class="nav-link text-white" href="index.php?controller=commande&action=liste">Commandes</a></li>
            <li class="nav-item mt-3"><a class="nav-link text-warning" href="index.php?controller=admin&action=logout">Déconnexion</a></li>
        </ul>
    </nav>
    <main class="flex-grow-1 p-4">

        <?php if (!empty($_SESSION['flash'])): ?>
            <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show">
                <?= htmlspecialchars($_SESSION['flash']['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['flash']); // affiché une fois, puis effacé ?>
        <?php endif; ?>

        <?= $content ?>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>