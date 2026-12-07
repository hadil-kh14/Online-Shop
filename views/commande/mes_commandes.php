<?php
$badge = ['en attente' => 'warning text-dark', 'validée' => 'primary', 'livrée' => 'success'];
?>
<h2 class="h4 mb-3">Mes commandes</h2>

<?php if (!$commandes): ?>
  <div class="alert alert-info">Vous n'avez pas encore passé de commande. <a href="index.php">Voir le catalogue</a></div>
<?php endif; ?>

<?php foreach ($commandes as $c): ?>
  <div class="card shadow-sm border-0 mb-3">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center">
      <div>
        <strong>Commande n°<?= (int) $c['id'] ?></strong>
        <span class="text-muted small ms-2"><?= htmlspecialchars($c['date_commande']) ?></span>
      </div>
      <span class="badge bg-<?= $badge[$c['statut']] ?? 'secondary' ?>"><?= htmlspecialchars($c['statut']) ?></span>
    </div>
    <div class="card-body">
      <table class="table table-sm mb-2">
        <?php foreach ($c['lignes'] as $l): ?>
          <tr>
            <td><?= htmlspecialchars($l['designation']) ?></td>
            <td class="text-end">× <?= (int) $l['quantite'] ?></td>
            <td class="text-end"><?= number_format($l['prix_unitaire'] * $l['quantite'], 2, ',', ' ') ?> DT</td>
          </tr>
        <?php endforeach; ?>
      </table>
      <div class="d-flex justify-content-between">
        <span class="text-muted">
          <?= $c['date_livraison'] ? 'Livraison prévue le ' . htmlspecialchars($c['date_livraison']) : 'Livraison : à confirmer' ?>
        </span>
        <strong>Total : <?= number_format($c['total'], 2, ',', ' ') ?> DT</strong>
      </div>
    </div>
  </div>
<?php endforeach; ?>
