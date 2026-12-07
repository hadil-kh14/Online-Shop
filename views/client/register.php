<div class="row justify-content-center">
  <div class="col-md-7 col-lg-6">
    <div class="card shadow-sm border-0">
      <div class="card-body p-4">
        <h2 class="h4 mb-3">Créer un compte</h2>

        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger">
            <ul class="mb-0">
              <?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form method="post" action="index.php?controller=client&action=register" novalidate>
          <div class="row g-2">
            <div class="col-6">
              <label class="form-label">Nom</label>
              <input type="text" name="nom" class="form-control" required value="<?= htmlspecialchars($old['nom'] ?? '') ?>">
            </div>
            <div class="col-6">
              <label class="form-label">Prénom</label>
              <input type="text" name="prenom" class="form-control" required value="<?= htmlspecialchars($old['prenom'] ?? '') ?>">
            </div>
          </div>
          <label class="form-label mt-2">E-mail</label>
          <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($old['email'] ?? '') ?>">
          <label class="form-label mt-2">Adresse de livraison</label>
          <textarea name="adresse" class="form-control" rows="2" required><?= htmlspecialchars($old['adresse'] ?? '') ?></textarea>
          <label class="form-label mt-2">Téléphone</label>
          <input type="tel" name="telephone" class="form-control" required value="<?= htmlspecialchars($old['telephone'] ?? '') ?>">
          <div class="row g-2 mt-0">
            <div class="col-6">
              <label class="form-label mt-2">Mot de passe</label>
              <input type="password" name="password" class="form-control" required minlength="6">
            </div>
            <div class="col-6">
              <label class="form-label mt-2">Confirmation</label>
              <input type="password" name="confirm" class="form-control" required>
            </div>
          </div>
          <button class="btn btn-warning w-100 mt-3">S'inscrire</button>
        </form>
        <p class="text-center small mt-3 mb-0">
          Déjà inscrit ? <a href="index.php?controller=client&action=login">Se connecter</a>
        </p>
      </div>
    </div>
  </div>
</div>
