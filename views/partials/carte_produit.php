<?php /** @var array $p */ ?> 
<?php
// Prix réellement payé + pourcentage de réduction
$enPromo    = (bool) $p['en_promo'];
$prixFinal  = $enPromo ? $p['prix_promo'] : $p['prix'];
$reduction  = $enPromo ? round(100 - $p['prix_promo'] * 100 / $p['prix']) : 0;
$lienDetail = 'index.php?controller=catalogue&action=detail&reference=' . (int) $p['reference'];
$enStock    = $p['quantite_stock'] > 0;
?>
<div class="card h-100 border-0 shadow-sm carte-produit">
    <a href="<?= $lienDetail ?>" class="position-relative d-block">
        <div class="ratio ratio-1x1 bg-light rounded-top overflow-hidden">
            <?php if ($p['photo']): ?>
                <img src="public/uploads/<?= htmlspecialchars($p['photo']) ?>"
                     alt="<?= htmlspecialchars($p['designation']) ?>" style="object-fit:cover">
            <?php else: ?>
                <div class="d-flex align-items-center justify-content-center text-muted">Pas de photo</div>
            <?php endif; ?>
        </div>
        <?php if ($enPromo): ?>
            <span class="badge bg-danger position-absolute top-0 start-0 m-2 fs-6">-<?= $reduction ?> %</span>
        <?php endif; ?>
        <?php if (!$enStock): ?>
            <span class="badge bg-dark position-absolute top-0 end-0 m-2">Rupture</span>
        <?php endif; ?>
    </a>

    <div class="card-body d-flex flex-column">
        <small class="text-muted"><?= htmlspecialchars($p['nom_categorie'] ?? '') ?></small>
        <h6 class="card-title mt-1">
            <a href="<?= $lienDetail ?>" class="text-reset text-decoration-none">
                <?= htmlspecialchars($p['designation']) ?>
            </a>
        </h6>

        <div class="mt-auto">
            <span class="fs-5 fw-bold <?= $enPromo ? 'text-danger' : '' ?>">
                <?= number_format($prixFinal, 2, ',', ' ') ?> DT
            </span>
            <?php if ($enPromo): ?>
                <del class="text-muted small ms-1"><?= number_format($p['prix'], 2, ',', ' ') ?></del>
            <?php endif; ?>

            <!-- Bouton pour le panier de Nour : elle branchera son JavaScript sur la classe "btn-ajouter-panier" -->
            <button type="button" class="btn btn-warning w-100 mt-2 btn-ajouter-panier"
                    data-reference="<?= (int) $p['reference'] ?>"
                    <?= $enStock ? '' : 'disabled' ?>>
                <?= $enStock ? '🛒 Ajouter au panier' : 'Indisponible' ?>
            </button>
        </div>
    </div>
</div>