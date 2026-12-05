<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Catégories</h2>
    <a href="index.php?controller=categorie&action=ajouter" class="btn btn-success">+ Ajouter</a>
</div>

<?php if (empty($categories)): ?>
    <p class="text-muted">Aucune catégorie pour le moment.</p>
<?php else: ?>
    <table class="table table-striped table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Code</th>
                <th>Nom</th>
                <th>Description</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($categories as $cat): ?>
            <tr>
                <td><span class="badge bg-secondary"><?= htmlspecialchars($cat['code']) ?></span></td>
                <td><?= htmlspecialchars($cat['nom']) ?></td>
                <td><?= htmlspecialchars($cat['description'] ?? '') ?></td>
                <td class="text-end">
                    <a href="index.php?controller=categorie&action=modifier&code=<?= urlencode($cat['code']) ?>"
                       class="btn btn-sm btn-outline-primary">Modifier</a>

                    <form method="post" action="index.php?controller=categorie&action=supprimer"
                          class="d-inline"
                          onsubmit="return confirm('Supprimer la catégorie <?= htmlspecialchars($cat['nom'], ENT_QUOTES) ?> ?');">
                        <input type="hidden" name="code" value="<?= htmlspecialchars($cat['code']) ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>