<?php
$badge = ['en attente' => 'warning text-dark', 'validée' => 'primary', 'livrée' => 'success'];
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2 class="h4 mb-0">Commandes</h2>
  <form method="get" class="d-flex gap-2">
    <input type="hidden" name="controller" value="adminCommande">
    <input type="hidden" name="action" value="liste">
    <select name="statut" class="form-select form-select-sm" onchange="this.form.submit()">
      <option value="">Tous les statuts</option>
      <?php foreach (['en attente', 'validée', 'livrée'] as $s): ?>
        <option value="<?= $s ?>" <?= $statut === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
      <?php endforeach; ?>
    </select>
  </form>
</div>

<table class="table table-hover align-middle bg-white shadow-sm">
  <thead><tr><th>N°</th><th>Client</th><th>Date</th><th>Total</th><th>Statut</th><th></th></tr></thead>
  <tbody>
  <?php foreach ($commandes as $c): ?>
    <tr>
      <td><?= (int) $c['id'] ?></td>
      <td><?= htmlspecialchars($c['client']) ?></td>
      <td><?= htmlspecialchars($c['date_commande']) ?></td>
      <td><?= number_format($c['total'], 2, ',', ' ') ?> DT</td>
      <td><span class="badge bg-<?= $badge[$c['statut']] ?? 'secondary' ?>"><?= htmlspecialchars($c['statut']) ?></span></td>
      <td><a class="btn btn-sm btn-outline-primary"
             href="index.php?controller=adminCommande&action=detail&id=<?= (int) $c['id'] ?>">Détail</a></td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$commandes): ?>
    <tr><td colspan="6" class="text-center text-muted">Aucune commande.</td></tr>
  <?php endif; ?>
  </tbody>
</table>
