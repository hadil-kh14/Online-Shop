<?php
// Couleur du badge selon le statut de la commande
$couleurStatut = [
    'en attente' => 'warning',
    'validée'    => 'primary',
    'livrée'     => 'success',
];

// Les 4 cartes du haut : [libellé, valeur, couleur, lien]
$cartes = [
    ['Produits',   $resume['produits'],   'primary', 'index.php?controller=produit&action=liste'],
    ['Catégories', $resume['categories'], 'info',    'index.php?controller=categorie&action=liste'],
    ['Clients',    $resume['clients'],    'success', null],
    ['Commandes',  $resume['commandes'],  'dark',    'index.php?controller=commande&action=liste'],
];
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Tableau de bord</h2>
    <span class="text-muted">Connecté : <?= htmlspecialchars($_SESSION['admin_email']) ?></span>
</div>

<!-- Ligne 1 : les 4 compteurs -->
<div class="row g-3 mb-3">
    <?php foreach ($cartes as [$libelle, $valeur, $couleur, $lien]): ?>
        <div class="col-6 col-lg-3">
            <div class="card border-0 shadow-sm border-start border-4 border-<?= $couleur ?> h-100">
                <div class="card-body">
                    <div class="text-muted small text-uppercase"><?= $libelle ?></div>
                    <div class="fs-2 fw-bold"><?= $valeur ?></div>
                    <?php if ($lien): ?>
                        <a href="<?= $lien ?>" class="small stretched-link text-decoration-none">Voir →</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Ligne 2 : chiffre d'affaires + commandes en attente -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm text-bg-success h-100">
            <div class="card-body">
                <div class="small text-uppercase opacity-75">Chiffre d'affaires (commandes validées et livrées)</div>
                <div class="fs-2 fw-bold"><?= number_format($resume['chiffre_affaires'], 2, ',', ' ') ?> DT</div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100 <?= $resume['en_attente'] > 0 ? 'text-bg-warning' : '' ?>">
            <div class="card-body">
                <div class="small text-uppercase opacity-75">⏳ Commandes en attente de validation</div>
                <div class="fs-2 fw-bold"><?= $resume['en_attente'] ?></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Stock faible -->
    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">⚠️ Stock faible (≤ 5)</div>
            <?php if (empty($stockFaible)): ?>
                <div class="card-body text-muted">Tous les stocks sont suffisants 👍</div>
            <?php else: ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($stockFaible as $p): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <a href="index.php?controller=produit&action=modifier&reference=<?= (int) $p['reference'] ?>"
                               class="text-decoration-none"><?= htmlspecialchars($p['designation']) ?></a>
                            <span class="badge <?= $p['quantite_stock'] == 0 ? 'bg-danger' : 'bg-warning text-dark' ?>">
                                <?= $p['quantite_stock'] == 0 ? 'Rupture' : (int) $p['quantite_stock'] . ' restant(s)' ?>
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

    <!-- Dernières commandes -->
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">🕒 Dernières commandes</div>
            <?php if (empty($commandes)): ?>
                <div class="card-body text-muted">Aucune commande pour le moment.</div>
            <?php else: ?>
                <table class="table table-sm mb-0 align-middle">
                    <thead class="table-light">
                        <tr><th>N°</th><th>Client</th><th>Date</th><th>Total</th><th>Statut</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($commandes as $c): ?>
                        <tr>
                            <td>#<?= (int) $c['id'] ?></td>
                            <td><?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($c['date_commande'])) ?></td>
                            <td><?= number_format($c['total'], 2, ',', ' ') ?> DT</td>
                            <td>
                                <span class="badge bg-<?= $couleurStatut[$c['statut']] ?? 'secondary' ?>">
                                    <?= htmlspecialchars($c['statut']) ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>