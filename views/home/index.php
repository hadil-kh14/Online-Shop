<!-- Bannière : dégradé aux couleurs du thème (theme.css) -->
<div class="p-5 mb-5 rounded-4 text-white"
     style="background: linear-gradient(135deg, var(--c-fonce), var(--c-mid) 55%, var(--c));">
    <h1 class="display-5 fw-bold">Nouvelle collection</h1>
    <p class="fs-5 mb-4">Robes, ensembles, hijabs et accessoires : trouvez votre style.</p>
    <a href="index.php?controller=catalogue&action=index" class="btn btn-light btn-lg">Découvrir le catalogue</a>
</div>

<!-- Catégories -->
<div class="d-flex flex-wrap gap-2 mb-5">
    <?php foreach ($categories as $cat): ?>
        <a href="index.php?controller=catalogue&action=index&categorie=<?= (int) $cat['code'] ?>"
           class="btn btn-outline-dark rounded-pill"><?= htmlspecialchars($cat['nom']) ?></a>
    <?php endforeach; ?>
</div>

<!-- Promos -->
<?php if (!empty($promos)): ?>
    <h2 class="mb-3">🔥 En promotion</h2>
    <div class="row row-cols-2 row-cols-md-4 g-3 mb-5">
        <?php foreach ($promos as $p): ?>
            <div class="col"><?php include __DIR__ . '/../partials/carte_produit.php'; ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Nouveautés -->
<h2 class="mb-3">✨ Nouveautés</h2>
<div class="row row-cols-2 row-cols-md-4 g-3">
    <?php foreach ($nouveautes as $p): ?>
        <div class="col"><?php include __DIR__ . '/../partials/carte_produit.php'; ?></div>
    <?php endforeach; ?>
</div>