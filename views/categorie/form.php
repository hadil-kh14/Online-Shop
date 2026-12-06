<h2 class="mb-4"><?= htmlspecialchars($titre) ?></h2>

<?php
$action = $modeEdition
    ? 'index.php?controller=categorie&action=modifier&code=' . (int) $categorie['code']
    : 'index.php?controller=categorie&action=ajouter';
?>

<form method="post" action="<?= $action ?>" class="col-md-6">

    <?php if ($modeEdition): ?>
        <p class="text-muted">Code : <span class="badge bg-secondary"><?= (int) $categorie['code'] ?></span></p>
    <?php endif; ?>

    <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" id="nom" name="nom" maxlength="100"
               class="form-control <?= isset($erreurs['nom']) ? 'is-invalid' : '' ?>"
               value="<?= htmlspecialchars($categorie['nom']) ?>" required>
        <div class="invalid-feedback"><?= htmlspecialchars($erreurs['nom'] ?? '') ?></div>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" rows="3"
                  class="form-control"><?= htmlspecialchars($categorie['description'] ?? '') ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="index.php?controller=categorie&action=liste" class="btn btn-secondary">Annuler</a>
</form>