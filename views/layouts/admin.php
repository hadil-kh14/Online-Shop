<?php /** @var string $content */ ?>
<?php
// Quelle page est ouverte ? (pour allumer le bon bouton du menu)
$ctl = $_GET['controller'] ?? 'admin';

$menu = [
    ['admin',     'dashboard', 'bi-house-door-fill', 'Tableau de bord'],
    ['categorie', 'liste',     'bi-grid-fill',       'Catégories'],
    ['produit',   'liste',     'bi-box-seam-fill',   'Produits'],
    ['adminCommande',  'liste',     'bi-cart-fill',       'Commandes'],
];
$initiale = strtoupper(substr($_SESSION['admin_email'] ?? 'A', 0, 1));

// Nombre de commandes en attente, affiché sur la cloche
$enAttente = (int) Database::getConnection()
    ->query("SELECT COUNT(*) FROM commande WHERE statut = 'en attente'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin – <?= htmlspecialchars($titre ?? '') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="public/css/style.css" rel="stylesheet">
    <link href="public/css/admin.css" rel="stylesheet">
</head>
<body>
<div class="admin-wrap">

    <!-- ============ MENU LATÉRAL ============ -->
    <aside class="admin-side">
        <div class="side-brand">
            <i class="bi bi-cart3"></i>
            <div>
                <div class="side-name">Online Shop</div>
                <div class="side-sub">Espace administration</div>
            </div>
        </div>

        <nav class="side-nav">
            <?php foreach ($menu as [$c, $action, $icone, $libelle]): ?>
                <a href="index.php?controller=<?= $c ?>&action=<?= $action ?>"
                   class="side-link <?= $ctl === $c ? 'active' : '' ?>">
                    <i class="bi <?= $icone ?>"></i> <?= $libelle ?>
                </a>
            <?php endforeach; ?>
            <hr>
            <a href="index.php?controller=admin&action=logout" class="side-link">
                <i class="bi bi-box-arrow-right"></i> Déconnexion
            </a>
        </nav>

        <i class="bi bi-bag-fill side-deco"></i>
    </aside>

    <!-- ============ ZONE PRINCIPALE ============ -->
    <div class="admin-main">

        <!-- Barre du haut -->
        <header class="topbar">
            <div class="topbar-search">
                <i class="bi bi-search"></i>
                <input type="text" id="recherche-topbar"
                    placeholder="<?= htmlspecialchars($recherchePlaceholder ?? 'Rechercher...') ?>">
            </div>

            <div class="topbar-right">
                <a href="index.php?controller=adminCommande&action=liste" class="topbar-bell" title="Commandes en attente">
                    <i class="bi bi-bell-fill"></i>
                    <?php if ($enAttente > 0): ?><span class="bell-badge"><?= $enAttente ?></span><?php endif; ?>
                </a>
                <div class="topbar-user">
                    <span class="avatar"><?= $initiale ?></span>
                    <span class="d-none d-md-inline"><?= htmlspecialchars($_SESSION['admin_email'] ?? '') ?></span>
                </div>
            </div>
        </header>

        <main class="admin-content">
            <?php if (!empty($_SESSION['flash'])): ?>
                <div class="alert alert-<?= $_SESSION['flash']['type'] ?> alert-dismissible fade show">
                    <?= htmlspecialchars($_SESSION['flash']['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                <?php unset($_SESSION['flash']); ?>
            <?php endif; ?>

            <?= $content ?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>