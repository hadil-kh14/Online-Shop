<?php $c = $commande; ?>
<a href="index.php?controller=adminCommande&action=liste" class="small">← Retour aux commandes</a>
<h2 class="h4 my-3">Commande n°<?= (int) $c['id'] ?> <span class="badge bg-secondary"><?= htmlspecialchars($c['statut']) ?></span></h2>

<div class="row g-3">
  <div class="col-md-5">
    <div class="card border-0 shadow-sm"><div class="card-body">
      <h3 class="h6">Client</h3>
      <?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?><br>
      <?= htmlspecialchars($c['email']) ?><br>
      <?= htmlspecialchars($c['telephone']) ?><br>
      <?= nl2br(htmlspecialchars($c['adresse'])) ?>
      <hr>
      Passée le <?= htmlspecialchars($c['date_commande']) ?><br>
      Livraison : <?= $c['date_livraison'] ? htmlspecialchars($c['date_livraison']) : '—' ?>
    </div></div>
  </div>

  <div class="col-md-7">
    <div class="card border-0 shadow-sm"><div class="card-body">
      <table class="table table-sm">
        <thead><tr><th>Produit</th><th class="text-end">Prix</th><th class="text-end">Qté</th><th class="text-end">Montant</th></tr></thead>
        <?php foreach ($lignes as $l): ?>
          <tr>
            <td><?= htmlspecialchars($l['designation']) ?></td>
            <td class="text-end"><?= number_format($l['prix_unitaire'], 2, ',', ' ') ?></td>
            <td class="text-end"><?= (int) $l['quantite'] ?></td>
            <td class="text-end"><?= number_format($l['prix_unitaire'] * $l['quantite'], 2, ',', ' ') ?></td>
          </tr>
        <?php endforeach; ?>
        <tfoot><tr><th colspan="3" class="text-end">Total</th>
          <th class="text-end"><?= number_format($c['total'], 2, ',', ' ') ?> DT</th></tr></tfoot>
      </table>

      <?php if ($c['statut'] === 'en attente'): ?>
        <form method="post" action="index.php?controller=adminCommande&action=valider" class="row g-2 align-items-end">
          <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
          <div class="col">
            <label class="form-label small mb-1">Date de livraison</label>
            <input type="date" name="date_livraison" class="form-control" required min="<?= date('Y-m-d') ?>">
          </div>
          <div class="col-auto"><button class="btn btn-primary">Valider et envoyer l'e-mail</button></div>
        </form>
      <?php elseif ($c['statut'] === 'validée'): ?>
        <form method="post" action="index.php?controller=adminCommande&action=livrer">
          <input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
          <button class="btn btn-success">Marquer comme livrée</button>
        </form>
      <?php endif; ?>
    </div></div>
  </div>
</div>
