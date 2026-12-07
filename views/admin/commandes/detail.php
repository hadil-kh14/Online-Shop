<?php
/** @var array $commande */
/** @var array $lignes */
$c = $commande;
$classes = ['en attente' => 'statut-attente', 'validée' => 'statut-validee', 'livrée' => 'statut-livree'];
?>
<link rel="stylesheet" href="public/css/commandes.css">

<div class="page-head">
  <div class="d-flex align-items-center gap-3">
    <div class="page-icon"><i class="bi bi-receipt"></i></div>
    <div>
      <h1>Commande n°<?= (int) $c['id'] ?></h1>
      <p><span class="statut <?= $classes[$c['statut']] ?? '' ?>"><?= htmlspecialchars($c['statut']) ?></span></p>
    </div>
  </div>
  <a class="btn-violet" href="index.php?controller=adminCommande&action=liste">
    <i class="bi bi-arrow-left-circle"></i> Retour aux commandes
  </a>
</div>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="panel info-bloc">
      <div class="info-titre"><i class="bi bi-person-circle"></i> Client</div>
      <strong><?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?></strong><br>
      <i class="bi bi-envelope"></i> <?= htmlspecialchars($c['email']) ?><br>
      <i class="bi bi-telephone"></i> <?= htmlspecialchars($c['telephone']) ?><br>
      <i class="bi bi-geo-alt"></i> <?= nl2br(htmlspecialchars($c['adresse'])) ?>
      <hr>
      <i class="bi bi-calendar-event"></i> Passée le <?= htmlspecialchars($c['date_commande']) ?><br>
      <i class="bi bi-truck"></i> Livraison : <?= $c['date_livraison'] ? htmlspecialchars($c['date_livraison']) : '—' ?>
    </div>
  </div>

  <div class="col-lg-8">
    <div class="panel panel-table">
      <table class="table-modern">
        <thead>
          <tr><th>Produit</th><th class="text-end">Prix</th><th class="text-end">Qté</th><th class="text-end">Montant</th></tr>
        </thead>
        <tbody>
        <?php foreach ($lignes as $l): ?>
          <tr>
            <td>
              <div class="d-flex align-items-center gap-3">
                <?php if ($l['photo']): ?>
                  <img class="prod-thumb" src="public/uploads/<?= htmlspecialchars($l['photo']) ?>" alt="">
                <?php else: ?>
                  <div class="prod-thumb prod-nophoto"><i class="bi bi-image"></i></div>
                <?php endif; ?>
                <strong><?= htmlspecialchars($l['designation']) ?></strong>
              </div>
            </td>
            <td class="text-end"><?= number_format($l['prix_unitaire'], 2, ',', ' ') ?></td>
            <td class="text-end"><?= (int) $l['quantite'] ?></td>
            <td class="text-end"><?= number_format($l['prix_unitaire'] * $l['quantite'], 2, ',', ' ') ?></td>
          </tr>
        <?php endforeach; ?>
        <tr class="total-ligne">
          <td colspan="3" class="text-end">Total</td>
          <td class="text-end"><?= number_format($c['total'], 2, ',', ' ') ?> DT</td>
        </tr>
        </tbody>
      </table>

      <div class="panel-form" style="padding:0 24px 24px">
        <?php if ($c['statut'] === 'en attente'): ?>
          <form method="post" action="index.php?controller=adminCommande&action=valider" class="form-livraison">
            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
            <div class="grow">
              <label for="date_livraison"><i class="bi bi-calendar-check"></i> Date de livraison</label>
              <input type="date" id="date_livraison" name="date_livraison" required min="<?= date('Y-m-d') ?>">
            </div>
            <button class="btn-violet"><i class="bi bi-envelope-check"></i> Valider et envoyer l'e-mail</button>
          </form>
        <?php elseif ($c['statut'] === 'validée'): ?>
          <form method="post" action="index.php?controller=adminCommande&action=livrer" class="form-livraison">
            <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
            <button class="btn-vert"><i class="bi bi-truck"></i> Marquer comme livrée</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
