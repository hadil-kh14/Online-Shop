<?php
/** @var string|null $error */
/** @var string $email */
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<link rel="stylesheet" href="public/css/auth.css">

<div class="login-card">
  <div class="login-left">
    <div class="login-brand">
      <i class="bi bi-cart3"></i>
      <div>
        <div class="brand-name">Online Shop</div>
        <div class="brand-sub">Votre boutique en ligne</div>
      </div>
    </div>
    <h1>Bon retour !</h1>
    <p>Connectez-vous pour retrouver votre panier et suivre vos commandes.</p>
    <div class="login-illustration">
      <div class="illu-chip chip-1"><i class="bi bi-bag-heart"></i></div>
      <div class="illu-chip chip-2"><i class="bi bi-truck"></i></div>
      <div class="illu-chip chip-3"><i class="bi bi-stars"></i></div>
      <div class="illu-circle"><i class="bi bi-bag-fill"></i></div>
    </div>
  </div>

  <div class="login-right">
    <div class="login-shield"><i class="bi bi-person-fill"></i></div>
    <h2>Connexion</h2>
    <p class="login-subtitle">Accédez à votre espace client</p>

    <?php if ($flash): ?>
      <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> text-start">
        <?= htmlspecialchars($flash['message']) ?>
      </div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
      <div class="alert alert-danger text-start"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="post" action="index.php?controller=client&action=login">
      <div class="field">
        <i class="bi bi-envelope field-icon"></i>
        <div class="field-body">
          <label for="email">Adresse e-mail</label>
          <input type="email" id="email" name="email" required value="<?= htmlspecialchars($email ?? '') ?>">
        </div>
      </div>
      <div class="field">
        <i class="bi bi-lock field-icon"></i>
        <div class="field-body">
          <label for="password">Mot de passe</label>
          <input type="password" id="password" name="password" required>
        </div>
      </div>
      <button class="btn-login">Se connecter</button>
    </form>

    <div class="login-secure"><span></span> Pas encore de compte ? <span></span></div>
    <a href="index.php?controller=client&action=register" class="fw-bold" style="color:var(--c)">Créer un compte</a>
    <a href="index.php" class="small mt-2 text-muted">← Retour à la boutique</a>
  </div>
</div>
