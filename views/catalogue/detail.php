<?php
/** @var array $produit */
/** @var array $similaires */
$enPromo   = (bool) $produit['en_promo'];
$prixFinal = $enPromo ? $produit['prix_promo'] : $produit['prix'];
$reduction = $enPromo ? round(100 - $produit['prix_promo'] * 100 / $produit['prix']) : 0;
$enStock   = $produit['quantite_stock'] > 0;
?>
<a href="index.php?controller=catalogue&action=index" class="small d-inline-block mb-3">← Retour au catalogue</a>

<div class="row g-4">
    <div class="col-md-5">
        <div class="ratio ratio-1x1 bg-light rounded-4 overflow-hidden shadow-sm position-relative">
            <?php if ($produit['photo']): ?>
                <img src="public/uploads/<?= htmlspecialchars($produit['photo']) ?>"
                     alt="<?= htmlspecialchars($produit['designation']) ?>" style="object-fit:cover">
            <?php else: ?>
                <div class="d-flex align-items-center justify-content-center text-muted">Pas de photo</div>
            <?php endif; ?>
            <?php if ($enPromo): ?>
                <span class="badge bg-danger position-absolute top-0 start-0 m-3 fs-5">-<?= $reduction ?> %</span>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-md-7">
        <small class="text-muted"><?= htmlspecialchars($produit['nom_categorie'] ?? '') ?></small>
        <h1 class="h2 mt-1"><?= htmlspecialchars($produit['designation']) ?></h1>

        <div class="my-3">
            <span class="display-6 fw-bold <?= $enPromo ? 'text-danger' : '' ?>">
                <?= number_format($prixFinal, 2, ',', ' ') ?> DT
            </span>
            <?php if ($enPromo): ?>
                <del class="text-muted fs-5 ms-2"><?= number_format($produit['prix'], 2, ',', ' ') ?> DT</del>
            <?php endif; ?>
        </div>

        <p>
            <?php if (!$enStock): ?>
                <span class="badge bg-dark">Rupture de stock</span>
            <?php elseif ($produit['quantite_stock'] <= 5): ?>
                <span class="badge bg-warning text-dark">Plus que <?= (int) $produit['quantite_stock'] ?> en stock</span>
            <?php else: ?>
                <span class="badge bg-success">En stock</span>
            <?php endif; ?>
        </p>

        <button type="button" class="btn btn-primary btn-lg btn-ajouter-panier"
                data-reference="<?= (int) $produit['reference'] ?>" <?= $enStock ? '' : 'disabled' ?>>
            🛒 <?= $enStock ? 'Ajouter au panier' : 'Indisponible' ?>
        </button>
    </div>
</div>

<?php if (!empty($similaires)): ?>
    <h2 class="h4 mt-5 mb-3">Produits similaires</h2>
    <div class="row row-cols-2 row-cols-lg-4 g-3">
        <?php foreach ($similaires as $p): ?>
            <div class="col"><?php include __DIR__ . '/../partials/carte_produit.php'; ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>