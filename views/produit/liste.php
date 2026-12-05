<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Produits <span class="badge bg-secondary"><?= count($produits) ?></span></h2>
    <a href="index.php?controller=produit&action=ajouter" class="btn btn-success">+ Ajouter</a>
</div>

<?php if (empty($produits)): ?>
    <p class="text-muted">Aucun produit pour le moment.</p>
<?php else: ?>
    <table class="table table-hover align-middle">
        <thead class="table-dark">
            <tr>
                <th>Photo</th>
                <th>Réf.</th>
                <th>Désignation</th>
                <th>Catégorie</th>
                <th>Prix</th>
                <th>Stock</th>
                <th>État</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($produits as $p): ?>
            <tr>
                <td>
                    <?php if ($p['photo']): ?>
                        <img src="public/uploads/<?= htmlspecialchars($p['photo']) ?>"
                             alt="" width="60" height="60" class="rounded" style="object-fit:cover">
                    <?php else: ?>
                        <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted"
                             style="width:60px;height:60px">—</div>
                    <?php endif; ?>
                </td>
                <td><?= (int) $p['reference'] ?></td>
                <td><?= htmlspecialchars($p['designation']) ?></td>
                <td><?= htmlspecialchars($p['nom_categorie'] ?? 'Sans catégorie') ?></td>
                <td>
                    <?php if ($p['en_promo']): ?>
                        <del class="text-muted"><?= number_format($p['prix'], 2, ',', ' ') ?></del><br>
                        <strong class="text-danger"><?= number_format($p['prix_promo'], 2, ',', ' ') ?> DT</strong>
                    <?php else: ?>
                        <?= number_format($p['prix'], 2, ',', ' ') ?> DT
                    <?php endif; ?>
                </td>
                <td>
                    <span class="<?= $p['quantite_stock'] <= 5 ? 'text-danger fw-bold' : '' ?>">
                        <?= (int) $p['quantite_stock'] ?>
                    </span>
                </td>
                <td>
                    <?= $p['disponible']
                        ? '<span class="badge bg-success">Disponible</span>'
                        : '<span class="badge bg-secondary">Indisponible</span>' ?>
                    <?php if ($p['en_promo']): ?><span class="badge bg-danger">Promo</span><?php endif; ?>
                </td>
                <td class="text-end">
                    <a href="index.php?controller=produit&action=modifier&reference=<?= (int) $p['reference'] ?>"
                       class="btn btn-sm btn-outline-primary">Modifier</a>
                    <form method="post" action="index.php?controller=produit&action=supprimer" class="d-inline"
                          onsubmit="return confirm('Supprimer ce produit ?');">
                        <input type="hidden" name="reference" value="<?= (int) $p['reference'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>