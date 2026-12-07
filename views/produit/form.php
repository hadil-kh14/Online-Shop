<?php
$action = $modeEdition
    ? 'index.php?controller=produit&action=modifier&reference=' . (int) $produit['reference']
    : 'index.php?controller=produit&action=ajouter';

// Petite fonction : renvoie "is-invalid" si le champ a une erreur
$err = fn(string $champ) => isset($erreurs[$champ]) ? 'is-invalid' : '';
// Petite fonction : affiche le message d'erreur d'un champ
$msg = function (string $champ) use ($erreurs) {
    if (isset($erreurs[$champ])) {
        echo '<div class="text-danger small mt-1">' . htmlspecialchars($erreurs[$champ]) . '</div>';
    }
};
$photoActuelle = !empty($produit['photo']) ? 'public/uploads/' . $produit['photo'] : '';
?>

<!-- En-tête de page -->
<div class="page-head">
    <div class="d-flex align-items-center gap-3">
        <span class="page-icon">
            <i class="bi <?= $modeEdition ? 'bi-pencil-square' : 'bi-plus-square-fill' ?>"></i>
        </span>
        <div>
            <h1><?= htmlspecialchars($titre) ?></h1>
            <p><?= $modeEdition ? 'Modifiez les informations du produit'
                                : 'Ajoutez un nouveau produit à votre boutique' ?></p>
        </div>
    </div>
    <a href="index.php?controller=produit&action=liste" class="btn-soft btn-soft-edit">
        <i class="bi bi-arrow-left"></i> Retour à la liste
    </a>
</div>

<!-- enctype obligatoire pour envoyer un fichier ! -->
<form method="post" action="<?= $action ?>" enctype="multipart/form-data">
<div class="row g-4">

    <!-- ===== Colonne gauche : informations ===== -->
    <div class="col-lg-8">
        <div class="panel panel-form">
            <div class="form-section-title"><i class="bi bi-box-seam-fill"></i> Informations du produit</div>

            <div class="row g-3">
                <div class="col-12">
                    <label for="designation" class="form-label">Désignation</label>
                    <div class="input-icon">
                        <i class="bi bi-bag-fill"></i>
                        <input type="text" id="designation" name="designation" maxlength="100" required
                               class="form-control <?= $err('designation') ?>" placeholder="Ex : Robe longue"
                               value="<?= htmlspecialchars($produit['designation']) ?>">
                    </div>
                    <?php $msg('designation'); ?>
                </div>

                <div class="col-md-6">
                    <label for="code_categorie" class="form-label">Catégorie</label>
                    <div class="input-icon">
                        <i class="bi bi-grid-fill"></i>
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
                    </div>
                    <?php $msg('code_categorie'); ?>
                </div>

                <div class="col-md-3 col-6">
                    <label for="prix" class="form-label">Prix (DT)</label>
                    <input type="number" step="0.01" min="0.01" id="prix" name="prix" required
                           class="form-control <?= $err('prix') ?>"
                           value="<?= htmlspecialchars((string) $produit['prix']) ?>">
                    <?php $msg('prix'); ?>
                </div>

                <div class="col-md-3 col-6">
                    <label for="quantite_stock" class="form-label">Stock</label>
                    <input type="number" min="0" step="1" id="quantite_stock" name="quantite_stock" required
                           class="form-control <?= $err('quantite_stock') ?>"
                           value="<?= htmlspecialchars((string) $produit['quantite_stock']) ?>">
                    <?php $msg('quantite_stock'); ?>
                </div>
            </div>

            <div class="form-section-title mt-4"><i class="bi bi-sliders"></i> Options de vente</div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="toggle-card" for="disponible">
                        <span>
                            <strong><i class="bi bi-eye-fill"></i> Disponible à la vente</strong>
                            <small>Visible dans le catalogue des clients</small>
                        </span>
                        <span class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="disponible" name="disponible"
                                   <?= $produit['disponible'] ? 'checked' : '' ?>>
                        </span>
                    </label>
                </div>
                <div class="col-md-6">
                    <label class="toggle-card" for="en_promo">
                        <span>
                            <strong><i class="bi bi-fire"></i> En promotion</strong>
                            <small>Affiche un prix réduit et un badge</small>
                        </span>
                        <span class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" role="switch" id="en_promo" name="en_promo"
                                   <?= $produit['en_promo'] ? 'checked' : '' ?>>
                        </span>
                    </label>
                </div>

                <!-- Ce bloc n'apparaît que si « En promotion » est coché -->
                <div class="col-md-6" id="bloc-promo">
                    <label for="prix_promo" class="form-label">Prix promo (DT)</label>
                    <input type="number" step="0.01" min="0.01" id="prix_promo" name="prix_promo"
                           class="form-control <?= $err('prix_promo') ?>"
                           value="<?= htmlspecialchars((string) ($produit['prix_promo'] ?? '')) ?>">
                    <?php $msg('prix_promo'); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- ===== Colonne droite : photo ===== -->
    <div class="col-lg-4">
        <div class="panel panel-form">
            <div class="form-section-title"><i class="bi bi-image-fill"></i> Photo</div>

            <!-- Cliquer sur la zone ouvre le choix du fichier -->
            <label for="photo" class="photo-zone">
                <img id="apercu" class="photo-apercu" alt="Aperçu"
                     src="<?= htmlspecialchars($photoActuelle) ?>" <?= $photoActuelle ? '' : 'hidden' ?>>
                <div id="apercu-vide" class="photo-apercu" <?= $photoActuelle ? 'hidden' : '' ?>>
                    <i class="bi bi-cloud-arrow-up-fill"></i>
                </div>
                <span class="photo-texte">Cliquez pour choisir une photo</span>
            </label>
            <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" class="visually-hidden">

            <div class="form-text mt-2">JPG, PNG ou WEBP, 2 Mo maximum.
                <?= $photoActuelle ? 'Laissez vide pour garder la photo actuelle.' : '' ?></div>
            <div id="photo-alerte" class="text-danger small mt-1" hidden></div>
            <?php $msg('photo'); ?>
        </div>
    </div>
</div>

<div class="form-actions mt-4">
    <button type="submit" class="btn-violet"><i class="bi bi-check-circle-fill"></i> Enregistrer</button>
    <a href="index.php?controller=produit&action=liste" class="btn-soft btn-soft-edit">Annuler</a>
</div>
</form>

<script>
// ----- 1. Afficher / cacher le prix promo selon la case « En promotion » -----
const casePromo = document.getElementById('en_promo');
const blocPromo = document.getElementById('bloc-promo');
function majPromo() { blocPromo.style.display = casePromo.checked ? '' : 'none'; }
casePromo.addEventListener('change', majPromo);
majPromo();

// ----- 2. Aperçu de la photo choisie (avant l'envoi) -----
const champPhoto = document.getElementById('photo');
const apercu     = document.getElementById('apercu');
const apercuVide = document.getElementById('apercu-vide');
const alertePhoto = document.getElementById('photo-alerte');

champPhoto.addEventListener('change', () => {
    const fichier = champPhoto.files[0];
    alertePhoto.hidden = true;
    if (!fichier) return;

    if (fichier.size > 2 * 1024 * 1024) {              // 2 Mo
        alertePhoto.textContent = 'Cette photo dépasse 2 Mo : elle sera refusée.';
        alertePhoto.hidden = false;
    }
    apercu.src = URL.createObjectURL(fichier);          // crée une adresse temporaire pour l'image
    apercu.hidden = false;
    apercuVide.hidden = true;
});
</script>