<?php
/** @var array $commandes */
/** @var string $statut */
$classes = ['en attente' => 'statut-attente', 'validée' => 'statut-validee', 'livrée' => 'statut-livree'];
$icones  = ['en attente' => 'bi-hourglass-split', 'validée' => 'bi-check-circle-fill', 'livrée' => 'bi-truck'];
?>
<link rel="stylesheet" href="public/css/commandes.css">

<div class="page-head">
  <div class="d-flex align-items-center gap-3">
    <div class="page-icon"><i class="bi bi-cart-fill"></i></div>
    <div>
      <h1>Commandes</h1>
      <p>Suivez et validez les commandes de vos clients</p>
    </div>
  </div>
  <div class="date-chip"><?= count($commandes) ?> commande(s)</div>
</div>

<div class="panel panel-table">
  <form method="get" class="toolbar">
    <input type="hidden" name="controller" value="adminCommande">
    <input type="hidden" name="action" value="liste">
    <div class="toolbar-item">
      <i class="bi bi-funnel"></i> Statut
      <select name="statut" onchange="this.form.submit()">
        <option value="">Tous</option>
        <?php foreach (['en attente', 'validée', 'livrée'] as $s): ?>
          <option value="<?= $s ?>" <?= $statut === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </form>

  <table class="table-modern">
    <thead>
      <tr><th>N°</th><th>Client</th><th>Date</th><th>Total</th><th>Statut</th><th class="text-end">Actions</th></tr>
    </thead>
    <tbody>
    <?php foreach ($commandes as $c): ?>
      <tr>
        <td><span class="code-pill"><?= (int) $c['id'] ?></span></td>
        <td><strong><?= htmlspecialchars($c['client']) ?></strong></td>
        <td><?= htmlspecialchars($c['date_commande']) ?></td>
        <td><strong><?= number_format($c['total'], 2, ',', ' ') ?> DT</strong></td>
        <td>
          <span class="statut <?= $classes[$c['statut']] ?? '' ?>">
            <i class="bi <?= $icones[$c['statut']] ?? 'bi-circle' ?>"></i> <?= htmlspecialchars($c['statut']) ?>
          </span>
        </td>
        <td class="text-end">
          <a class="btn-soft btn-soft-edit"
             href="index.php?controller=adminCommande&action=detail&id=<?= (int) $c['id'] ?>">
            <i class="bi bi-eye-fill"></i> Détail
          </a>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$commandes): ?>
      <tr><td colspan="6"><div class="panel-vide"><i class="bi bi-inbox"></i> Aucune commande pour le moment.</div></td></tr>
    <?php endif; ?>
    </tbody>
  </table>

  <div class="table-foot">
    <span class="text-muted">Affichage de <?= count($commandes) ?> commande(s)</span>
  </div>
</div>
