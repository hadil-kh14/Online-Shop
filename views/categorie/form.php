<h2 class="mb-4"><?= htmlspecialchars($titre) ?></h2>

<?php
// URL d'envoi : différente selon qu'on ajoute ou qu'on modifie
$action = $modeEdition
    ? 'index.php?controller=categorie&action=modifier&code=' . urlencode($categorie['code'])
    : 'index.php?controller=categorie&action=ajouter';
?>

<form method="post" action="<?= $action ?>" class="col-md-6">
    <div class="mb-3">
        <label for="code" class="form-label">Code</label>
        <input type="text" id="code" name="code"
               class="form-control <?= isset($erreurs['code']) ? 'is-invalid' : '' ?>"
               value="<?= htmlspecialchars($categorie['code']) ?>"
               <?= $modeEdition ? 'readonly' : 'required' ?>>
        <div class="invalid-feedback"><?= $erreurs['code'] ?? '' ?></div>
        <?php if ($modeEdition): ?>
            <div class="form-text">Le code ne peut pas être modifié.</div>
        <?php endif; ?>
    </div>

    <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" id="nom" name="nom"
               class="form-control <?= isset($erreurs['nom']) ? 'is-invalid' : '' ?>"
               value="<?= htmlspecialchars($categorie['nom']) ?>" required>
        <div class="invalid-feedback"><?= $erreurs['nom'] ?? '' ?></div>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Description</label>
        <textarea id="description" name="description" rows="3"
                  class="form-control"><?= htmlspecialchars($categorie['description'] ?? '') ?></textarea>
    </div>

    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="index.php?controller=categorie&action=liste" class="btn btn-secondary">Annuler</a>
</form>