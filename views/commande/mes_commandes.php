<?php
/** @var array $commandes */
$classes = ['en attente' => 'statut-attente', 'validée' => 'statut-validee', 'livrée' => 'statut-livree'];
?>
<link rel="stylesheet" href="public/css/commandes.css">

<h2 class="page-titre">📦 Mes commandes</h2>

<?php if (!$commandes): ?>
  <div class="panier-vide">
    Vous n'avez pas encore passé de commande.<br>
    <a class="btn btn-primary mt-3" href="index.php">Voir le catalogue</a>
  </div>
<?php endif; ?>

<?php foreach ($commandes as $c): ?>
  <div class="cmd-card">
    <div class="cmd-head">
      <div>
        <span class="cmd-num">Commande n°<?= (int) $c['id'] ?></span>
        <span class="cmd-date"><?= htmlspecialchars($c['date_commande']) ?></span>
      </div>
      <span class="statut <?= $classes[$c['statut']] ?? '' ?>"><?= htmlspecialchars($c['statut']) ?></span>
    </div>
    <div class="cmd-body">
      <?php foreach ($c['lignes'] as $l): ?>
        <div class="cmd-ligne">
          <?php if ($l['photo']): ?>
            <img src="public/uploads/<?= htmlspecialchars($l['photo']) ?>" alt="">
          <?php else: ?>
            <div class="cmd-nophoto"></div>
          <?php endif; ?>
          <span class="nom"><?= htmlspecialchars($l['designation']) ?></span>
          <span class="text-muted">× <?= (int) $l['quantite'] ?></span>
          <strong><?= number_format($l['prix_unitaire'] * $l['quantite'], 2, ',', ' ') ?> DT</strong>
        </div>
      <?php endforeach; ?>
      <div class="cmd-foot">
        <span><?= $c['date_livraison'] ? '🚚 Livraison prévue le ' . htmlspecialchars($c['date_livraison']) : '🚚 Livraison : à confirmer' ?></span>
        <strong>Total : <?= number_format($c['total'], 2, ',', ' ') ?> DT</strong>
      </div>
    </div>
  </div>
<?php endforeach; ?>
