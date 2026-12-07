<?php
[$cls, $lib] = classeStatut($commande['statut'] ?? '');
function classeStatut(string $s): array
{
    $s = mb_strtolower($s);
    if (str_contains($s, 'livr'))  return ['etat-ok', 'Livrée'];
    if (str_contains($s, 'valid')) return ['pill-5', 'Validée'];
    return ['pill-3', 'En attente'];
}
$statut = mb_strtolower($commande['statut'] ?? '');
?>
<a href="index.php?controller=commande&action=liste" class="btn-soft btn-soft-edit mb-3">← Retour aux commandes</a>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="panel panel-table">
            <div class="panel-head" style="padding:20px 20px 0">
                <h5><i class="bi bi-bag"></i> Articles de la commande</h5>
            </div>
            <table class="table-modern">
                <thead><tr><th>Photo</th><th>Produit</th><th>Prix unit.</th><th>Qté</th><th class="text-end">Sous-total</th></tr></thead>
                <tbody>
                <?php foreach ($lignes as $l): ?>
                    <tr>
                        <td><?php if ($l['photo']): ?>
                            <img src="public/uploads/<?= htmlspecialchars($l['photo']) ?>" alt="" style="width:56px;height:56px;object-fit:cover;border-radius:12px">
                        <?php endif; ?></td>
                        <td><strong><?= htmlspecialchars($l['designation']) ?></strong></td>
                        <td><?= number_format($l['prix_unitaire'], 2, ',', ' ') ?> DT</td>
                        <td><?= (int) $l['quantite'] ?></td>
                        <td class="text-end"><strong><?= number_format($l['prix_unitaire'] * $l['quantite'], 2, ',', ' ') ?> DT</strong></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr><td colspan="4" class="text-end fw-bold" style="padding:16px 20px">Total</td>
                        <td class="text-end fw-bold" style="padding:16px 20px;color:var(--c-fonce);font-size:1.15rem">
                            <?= number_format($commande['total'], 2, ',', ' ') ?> DT</td></tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel mb-4">
            <div class="panel-head"><h5><i class="bi bi-receipt"></i> Commande #<?= (int) $commande['id'] ?></h5>
                <span class="pill <?= $cls ?>"><?= $lib ?></span></div>
            <p class="mb-1 text-muted small">Passée le</p>
            <p><strong><?= date('d/m/Y à H:i', strtotime($commande['date_commande'])) ?></strong></p>
            <?php if (!empty($commande['date_livraison'])): ?>
                <p class="mb-1 text-muted small">Livraison prévue le</p>
                <p><strong><?= date('d/m/Y', strtotime($commande['date_livraison'])) ?></strong></p>
            <?php endif; ?>
        </div>

        <div class="panel mb-4">
            <div class="panel-head"><h5><i class="bi bi-person"></i> Client</h5></div>
            <p class="mb-1"><strong><?= htmlspecialchars(trim($commande['prenom'] . ' ' . $commande['nom'])) ?></strong></p>
            <p class="mb-1"><i class="bi bi-envelope"></i> <?= htmlspecialchars($commande['email'] ?? '') ?></p>
            <?php if (!empty($commande['telephone'])): ?><p class="mb-1"><i class="bi bi-telephone"></i> <?= htmlspecialchars($commande['telephone']) ?></p><?php endif; ?>
            <?php if (!empty($commande['adresse'])): ?><p class="mb-0"><i class="bi bi-geo-alt"></i> <?= htmlspecialchars($commande['adresse']) ?></p><?php endif; ?>
        </div>

        <?php if (str_contains($statut, 'attente')): ?>
            <div class="panel">
                <div class="panel-head"><h5><i class="bi bi-check2-circle"></i> Valider la commande</h5></div>
                <form method="post" action="index.php?controller=commande&action=valider">
                    <input type="hidden" name="id" value="<?= (int) $commande['id'] ?>">
                    <label class="form-label small fw-semibold">Date de livraison</label>
                    <input type="date" name="date_livraison" class="form-control mb-3" required min="<?= date('Y-m-d') ?>">
                    <button class="btn btn-primary w-100">Valider</button>
                </form>
            </div>
        <?php elseif (str_contains($statut, 'valid')): ?>
            <div class="panel">
                <form method="post" action="index.php?controller=commande&action=livrer">
                    <input type="hidden" name="id" value="<?= (int) $commande['id'] ?>">
                    <button class="btn btn-primary w-100">📦 Marquer comme livrée</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>