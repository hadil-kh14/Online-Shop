<div class="login-card">

    <!-- Partie gauche : bienvenue -->
    <div class="login-left">
        <div class="login-brand">
            <i class="bi bi-cart3"></i>
            <div>
                <div class="brand-name">Online Shop</div>
                <div class="brand-sub">Espace administration</div>
            </div>
        </div>

        <h1>Bon retour !</h1>
        <p>Connectez-vous pour gérer votre boutique et développer votre activité.</p>

        <!-- Illustration faite avec des icônes -->
        <div class="login-illustration">
            <div class="illu-circle"><i class="bi bi-shop"></i></div>
            <span class="illu-chip chip-1"><i class="bi bi-tag-fill"></i></span>
            <span class="illu-chip chip-2"><i class="bi bi-percent"></i></span>
            <span class="illu-chip chip-3"><i class="bi bi-bag-heart-fill"></i></span>
        </div>
    </div>

    <!-- Partie droite : formulaire -->
    <div class="login-right">
        <div class="login-shield"><i class="bi bi-person-check-fill"></i></div>
        <h2>Espace administrateur</h2>
        <p class="login-subtitle">Connectez-vous à votre compte</p>

        <?php if ($erreur): ?>
            <div class="alert alert-danger py-2"><?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>

        <form method="post" action="index.php?controller=admin&action=login">
            <div class="field">
                <i class="bi bi-envelope-fill field-icon"></i>
                <div class="field-body">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" required
                           value="<?= htmlspecialchars($email) ?>" autocomplete="username">
                </div>
            </div>

            <div class="field">
                <i class="bi bi-lock-fill field-icon"></i>
                <div class="field-body">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" required
                           autocomplete="current-password">
                </div>
                <button type="button" class="field-toggle" id="toggle-mdp" aria-label="Afficher le mot de passe">
                    <i class="bi bi-eye-fill"></i>
                </button>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-box-arrow-in-right"></i> Se connecter
            </button>
        </form>

        <div class="login-secure"><span></span><i class="bi bi-lock-fill"></i> Accès sécurisé <span></span></div>
    </div>
</div>

<script>
// Bouton "œil" : afficher / masquer le mot de passe
const champ  = document.getElementById('password');
const bouton = document.getElementById('toggle-mdp');
bouton.addEventListener('click', () => {
    const visible = champ.type === 'text';
    champ.type = visible ? 'password' : 'text';
    bouton.innerHTML = visible ? '<i class="bi bi-eye-fill"></i>' : '<i class="bi bi-eye-slash-fill"></i>';
});
</script>