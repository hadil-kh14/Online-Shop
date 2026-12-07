<?php
$action = $modeEdition
    ? 'index.php?controller=categorie&action=modifier&code=' . (int) $categorie['code']
    : 'index.php?controller=categorie&action=ajouter';
?>

<!-- En-tête de page -->
<div class="page-head">
    <div class="d-flex align-items-center gap-3">
        <span class="page-icon">
            <i class="bi <?= $modeEdition ? 'bi-pencil-square' : 'bi-plus-square-fill' ?>"></i>
        </span>
        <div>
            <h1><?= htmlspecialchars($titre) ?></h1>
            <p><?= $modeEdition ? 'Modifiez les informations de la catégorie'
                                : 'Créez une nouvelle catégorie pour votre boutique' ?></p>
        </div>
    </div>
    <a href="index.php?controller=categorie&action=liste" class="btn-soft btn-soft-edit">
        <i class="bi bi-arrow-left"></i> Retour à la liste
    </a>
</div>

<div class="panel panel-form" style="max-width: 720px">
    <form method="post" action="<?= $action ?>">

        <div class="form-section-title"><i class="bi bi-grid-fill"></i> Informations</div>

        <?php if ($modeEdition): ?>
            <p class="mb-3 text-muted">
                Code de la catégorie : <span class="code-pill ms-1"><?= (int) $categorie['code'] ?></span>
            </p>
        <?php endif; ?>

        <div class="mb-3">
            <label for="nom" class="form-label">Nom de la catégorie</label>
            <div class="input-icon">
                <i class="bi bi-tag-fill"></i>
                <input type="text" id="nom" name="nom" maxlength="100" required
                       class="form-control <?= isset($erreurs['nom']) ? 'is-invalid' : '' ?>"
                       placeholder="Ex : Robes"
                       value="<?= htmlspecialchars($categorie['nom']) ?>">
            </div>
            <?php if (isset($erreurs['nom'])): ?>
                <div class="text-danger small mt-1"><?= htmlspecialchars($erreurs['nom']) ?></div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description <small class="text-muted">(facultatif)</small></label>
            <textarea id="description" name="description" rows="4" class="form-control"
                      placeholder="Quelques mots sur cette catégorie..."><?= htmlspecialchars($categorie['description'] ?? '') ?></textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-violet"><i class="bi bi-check-circle-fill"></i> Enregistrer</button>
            <a href="index.php?controller=categorie&action=liste" class="btn-soft btn-soft-edit">Annuler</a>
        </div>
    </form>
</div>