<div class="row">
    <!-- ===== Colonne gauche : catégories (filtrent en direct) ===== -->
    <aside class="col-md-3 mb-4">
        <h5 class="mb-3">Catégories</h5>
        <div class="list-group" id="liste-categories">
            <a href="index.php?controller=catalogue&action=index"
               class="list-group-item list-group-item-action cat-lien <?= $categorieActive ? '' : 'active' ?>"
               data-categorie="" data-nom="Catalogue" data-description="">
                Tous les produits
            </a>
            <?php foreach ($categories as $cat): ?>
                <a href="index.php?controller=catalogue&action=index&categorie=<?= (int) $cat['code'] ?>"
                   class="list-group-item list-group-item-action cat-lien
                          <?= ($categorieActive && $categorieActive['code'] == $cat['code']) ? 'active' : '' ?>"
                   data-categorie="<?= (int) $cat['code'] ?>"
                   data-nom="<?= htmlspecialchars($cat['nom']) ?>"
                   data-description="<?= htmlspecialchars($cat['description'] ?? '') ?>">
                    <?= htmlspecialchars($cat['nom']) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </aside>

    <!-- ===== Colonne droite ===== -->
    <section class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="mb-0" id="titre-catalogue"><?= htmlspecialchars($titre) ?></h2>
            <span class="text-muted" id="compteur" aria-live="polite"><?= count($produits) ?> produit(s)</span>
        </div>
        <p class="text-muted" id="desc-categorie"><?= htmlspecialchars($categorieActive['description'] ?? '') ?></p>

        <!-- Barre de recherche et filtres -->
        <div class="filtres mb-4">
            <div class="row g-2 align-items-end">
                <div class="col-12 col-lg-5">
                    <label for="f-q" class="form-label small mb-1">Rechercher</label>
                    <div class="input-group">
                        <span class="input-group-text">🔍</span>
                        <input type="search" id="f-q" class="form-control" placeholder="Robe, hijab, accessoires..."
                               autocomplete="off">
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <label for="f-min" class="form-label small mb-1">Prix min (DT)</label>
                    <input type="number" id="f-min" class="form-control" min="0" step="1" placeholder="0">
                </div>
                <div class="col-6 col-lg-2">
                    <label for="f-max" class="form-label small mb-1">Prix max (DT)</label>
                    <input type="number" id="f-max" class="form-control" min="0" step="1" placeholder="500">
                </div>
                <div class="col-12 col-lg-3">
                    <label for="f-tri" class="form-label small mb-1">Trier par</label>
                    <select id="f-tri" class="form-select">
                        <option value="nouveautes">Nouveautés</option>
                        <option value="prix_asc">Prix croissant</option>
                        <option value="prix_desc">Prix décroissant</option>
                        <option value="nom">Nom (A → Z)</option>
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="f-promo">
                    <label class="form-check-label" for="f-promo">🔥 Seulement les promotions</label>
                </div>
                <button type="button" id="f-reset" class="btn btn-sm btn-outline-secondary">Réinitialiser</button>
            </div>
            <div id="f-alerte" class="text-danger small mt-2" hidden></div>
        </div>

        <!-- La grille : PHP la remplit au premier chargement, JavaScript ensuite -->
        <div class="row row-cols-2 row-cols-lg-3 g-3" id="grille-produits">
            <?php foreach ($produits as $p): ?>
                <div class="col"><?php include __DIR__ . '/../partials/carte_produit.php'; ?></div>
            <?php endforeach; ?>
        </div>

        <div id="message-vide" class="alert alert-light text-center mt-3" <?= empty($produits) ? '' : 'hidden' ?>>
            <span>Aucun produit ne correspond à votre recherche.</span>
        </div>
    </section>
</div>

<script src="public/js/catalogue.js"></script>