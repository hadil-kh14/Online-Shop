<div class="row justify-content-center">
  <div class="col-md-6 col-lg-4">
    <div class="card shadow-sm border-0">
      <div class="card-body p-4">
        <h2 class="h4 mb-3">Connexion</h2>

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" action="index.php?controller=client&action=login">
          <label class="form-label">E-mail</label>
          <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($email ?? '') ?>">
          <label class="form-label mt-2">Mot de passe</label>
          <input type="password" name="password" class="form-control" required>
          <button class="btn btn-warning w-100 mt-3">Se connecter</button>
        </form>
        <p class="text-center small mt-3 mb-0">
          Pas encore de compte ? <a href="index.php?controller=client&action=register">S'inscrire</a>
        </p>
      </div>
    </div>
  </div>
</div>
