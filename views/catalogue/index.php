<div class="row">
    <!-- Colonne gauche : catégories -->
    <aside class="col-md-3 mb-4">
        <h5 class="mb-3">Catégories</h5>
        <div class="list-group">
            <a href="index.php?controller=catalogue&action=index"
               class="list-group-item list-group-item-action <?= $categorieActive ? '' : 'active' ?>">
                Tous les produits
            </a>
            <?php foreach ($categories as $cat): ?>
                <a href="index.php?controller=catalogue&action=index&categorie=<?= (int) $cat['code'] ?>"
                   class="list-group-item list-group-item-action
                          <?= ($categorieActive && $categorieActive['code'] == $cat['code']) ? 'active' : '' ?>">
                    <?= htmlspecialchars($cat['nom']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </aside>

    <!-- Colonne droite : produits -->
    <section class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="mb-0"><?= htmlspecialchars($titre) ?></h2>
            <span class="text-muted"><?= count($produits) ?> produit(s)</span>
        </div>

        <?php if ($categorieActive && $categorieActive['description']): ?>
            <p class="text-muted"><?= htmlspecialchars($categorieActive['description']) ?></p>
        <?php endif; ?>

        <!-- La barre de recherche arrivera ici en phase 8 -->

        <?php if (empty($produits)): ?>
            <div class="alert alert-light">Aucun produit dans cette catégorie pour le moment.</div>
        <?php else: ?>
            <div class="row row-cols-2 row-cols-lg-3 g-3" id="grille-produits">
                <?php foreach ($produits as $p): ?>
                    <div class="col"><?php include __DIR__ . '/../partials/carte_produit.php'; ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>