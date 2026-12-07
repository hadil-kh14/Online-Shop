<?php
/** @var array $old */
/** @var array $errors */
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
    <h1>Bienvenue !</h1>
    <p>Créez votre compte pour commander et suivre vos livraisons.</p>
    <div class="login-illustration">
      <div class="illu-chip chip-1"><i class="bi bi-gift"></i></div>
      <div class="illu-chip chip-2"><i class="bi bi-credit-card"></i></div>
      <div class="illu-chip chip-3"><i class="bi bi-heart"></i></div>
      <div class="illu-circle"><i class="bi bi-person-plus-fill"></i></div>
    </div>
  </div>

  <div class="login-right">
    <h2>Inscription</h2>
    <p class="login-subtitle">Quelques informations et c'est parti</p>

    <?php if ($flash): ?>
      <div class="alert alert-<?= htmlspecialchars($flash['type']) ?> text-start"><?= htmlspecialchars($flash['message']) ?></div>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger text-start py-2">
        <ul class="mb-0 small">
          <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" action="index.php?controller=client&action=register" novalidate>
      <div style="display:flex; gap:12px">
        <div class="field" style="flex:1">
          <i class="bi bi-person field-icon"></i>
          <div class="field-body"><label>Nom</label>
            <input type="text" name="nom" required value="<?= htmlspecialchars($old['nom'] ?? '') ?>"></div>
        </div>
        <div class="field" style="flex:1">
          <i class="bi bi-person field-icon"></i>
          <div class="field-body"><label>Prénom</label>
            <input type="text" name="prenom" required value="<?= htmlspecialchars($old['prenom'] ?? '') ?>"></div>
        </div>
      </div>
      <div class="field">
        <i class="bi bi-envelope field-icon"></i>
        <div class="field-body"><label>Adresse e-mail</label>
          <input type="email" name="email" required value="<?= htmlspecialchars($old['email'] ?? '') ?>"></div>
      </div>
      <div class="field">
        <i class="bi bi-geo-alt field-icon"></i>
        <div class="field-body"><label>Adresse de livraison</label>
          <input type="text" name="adresse" required value="<?= htmlspecialchars($old['adresse'] ?? '') ?>"></div>
      </div>
      <div class="field">
        <i class="bi bi-telephone field-icon"></i>
        <div class="field-body"><label>Téléphone</label>
          <input type="tel" name="telephone" required value="<?= htmlspecialchars($old['telephone'] ?? '') ?>"></div>
      </div>
      <div style="display:flex; gap:12px">
        <div class="field" style="flex:1">
          <i class="bi bi-lock field-icon"></i>
          <div class="field-body"><label>Mot de passe</label>
            <input type="password" name="password" required minlength="6"></div>
        </div>
        <div class="field" style="flex:1">
          <i class="bi bi-lock-fill field-icon"></i>
          <div class="field-body"><label>Confirmation</label>
            <input type="password" name="confirm" required></div>
        </div>
      </div>
      <button class="btn-login">Créer mon compte</button>
    </form>

    <div class="login-secure"><span></span> Déjà inscrit ? <span></span></div>
    <a href="index.php?controller=client&action=login" class="fw-bold" style="color:var(--c)">Se connecter</a>
  </div>
</div>
