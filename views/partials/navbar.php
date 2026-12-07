<nav class="navbar navbar-expand-lg navbar-dark nav-theme">
  <div class="container">
    <a class="navbar-brand" href="index.php">🛍️ Boutique</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Catalogue</a></li>
      </ul>

      <ul class="navbar-nav align-items-lg-center gap-lg-2">
        <li class="nav-item">
          <a class="nav-link position-relative" href="index.php?controller=panier&action=index">
            🛒 Panier
            <span id="cart-count" class="badge rounded-pill bg-light text-dark">
              <?= array_sum($_SESSION['panier'] ?? []) ?>
            </span>
          </a>
        </li>

        <?php if (!empty($_SESSION['client_id'])): ?>
          <li class="nav-item"><a class="nav-link" href="index.php?controller=commande&action=mes">Mes commandes</a></li>
          <li class="nav-item"><span class="navbar-text">Bonjour, <?= htmlspecialchars($_SESSION['client_nom'] ?? '') ?></span></li>
          <li class="nav-item"><a class="nav-link" href="index.php?controller=client&action=logout">Déconnexion</a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="index.php?controller=client&action=login">Connexion</a></li>
          <li class="nav-item"><a class="btn btn-light btn-sm" href="index.php?controller=client&action=register">Inscription</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<link rel="stylesheet" href="public/css/commandes.css">
<script src="public/js/panier.js" defer></script>
