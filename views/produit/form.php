<h2 class="mb-4"><?= htmlspecialchars($titre) ?></h2>

<?php
$action = $modeEdition
    ? 'index.php?controller=produit&action=modifier&reference=' . (int) $produit['reference']
    : 'index.php?controller=produit&action=ajouter';

// Petite fonction locale : classe CSS + message d'erreur d'un champ
$err = fn(string $champ) => isset($erreurs[$champ]) ? 'is-invalid' : '';
?>

<!-- enctype obligatoire pour envoyer un fichier ! -->
<form method="post" action="<?= $action ?>" enctype="multipart/form-data" class="row g-3 col-lg-8">

    <div class="col-12">
        <label for="designation" class="form-label">Désignation</label>
        <input type="text" id="designation" name="designation" maxlength="100" required
               class="form-control <?= $err('designation') ?>"
               value="<?= htmlspecialchars($produit['designation']) ?>">
        <div class="invalid-feedback"><?= htmlspecialchars($erreurs['designation'] ?? '') ?></div>
    </div>

    <div class="col-md-6">
        <label for="code_categorie" class="form-label">Catégorie</label>
        <select id="code_categorie" name="code_categorie" required
                class="form-select <?= $err('code_categorie') ?>">
            <option value="">-- Choisir --</option>
            <?php foreach ($categories as $cat): ?>
                <option value="<?= (int) $cat['code'] ?>"
                    <?= (int) $cat['code'] === (int) $produit['code_categorie'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($cat['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <div class="invalid-feedback"><?= htmlspecialchars($erreurs['code_categorie'] ?? '') ?></div>
    </div>

    <div class="col-md-3">
        <label for="prix" class="form-label">Prix (DT)</label>
        <input type="number" step="0.01" min="0.01" id="prix" name="prix" required
               class="form-control <?= $err('prix') ?>"
               value="<?= htmlspecialchars((string) $produit['prix']) ?>">
        <div class="invalid-feedback"><?= htmlspecialchars($erreurs['prix'] ?? '') ?></div>
    </div>

    <div class="col-md-3">
        <label for="quantite_stock" class="form-label">Stock</label>
        <input type="number" min="0" step="1" id="quantite_stock" name="quantite_stock" required
               class="form-control <?= $err('quantite_stock') ?>"
               value="<?= htmlspecialchars((string) $produit['quantite_stock']) ?>">
        <div class="invalid-feedback"><?= htmlspecialchars($erreurs['quantite_stock'] ?? '') ?></div>
    </div>

    <div class="col-md-6">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="disponible" name="disponible"
                   <?= $produit['disponible'] ? 'checked' : '' ?>>
            <label class="form-check-label" for="disponible">Disponible à la vente</label>
        </div>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="en_promo" name="en_promo"
                   <?= $produit['en_promo'] ? 'checked' : '' ?>>
            <label class="form-check-label" for="en_promo">En promotion</label>
        </div>
    </div>

    <!-- Ce bloc n'apparaît que si « En promotion » est coché (voir le script en bas) -->
    <div class="col-md-6" id="bloc-promo">
        <label for="prix_promo" class="form-label">Prix promo (DT)</label>
        <input type="number" step="0.01" min="0.01" id="prix_promo" name="prix_promo"
               class="form-control <?= $err('prix_promo') ?>"
               value="<?= htmlspecialchars((string) ($produit['prix_promo'] ?? '')) ?>">
        <div class="invalid-feedback"><?= htmlspecialchars($erreurs['prix_promo'] ?? '') ?></div>
    </div>

    <div class="col-12">
        <label for="photo" class="form-label">Photo <small class="text-muted">(JPG, PNG, WEBP – 2 Mo max)</small></label>
        <?php if (!empty($produit['photo'])): ?>
            <div class="mb-2">
                <img src="public/uploads/<?= htmlspecialchars($produit['photo']) ?>"
                     alt="Photo actuelle" height="100" class="rounded border">
                <div class="form-text">Laissez vide pour garder la photo actuelle.</div>
            </div>
        <?php endif; ?>
        <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp"
               class="form-control <?= $err('photo') ?>">
        <div class="invalid-feedback"><?= htmlspecialchars($erreurs['photo'] ?? '') ?></div>
    </div>

    <div class="col-12">
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="index.php?controller=produit&action=liste" class="btn btn-secondary">Annuler</a>
    </div>
</form>

<script>
// Afficher / cacher le champ "prix promo" selon la case "En promotion"
const casePromo = document.getElementById('en_promo');
const blocPromo = document.getElementById('bloc-promo');

function majPromo() {
    blocPromo.style.display = casePromo.checked ? '' : 'none';
}
casePromo.addEventListener('change', majPromo);   // à chaque clic sur la case
majPromo();                                        // et une fois au chargement
</script>