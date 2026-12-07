<?php
$couleurStatut = ['en attente' => 'warning', 'validée' => 'primary', 'livrée' => 'success'];

// [libellé, valeur, classe de couleur, icône principale, grande icône en fond, lien]
$cartes = [
    ['Produits',   $resume['produits'],   'c-violet', 'bi-box-seam-fill', 'bi-bag-fill',  'index.php?controller=produit&action=liste'],
    ['Catégories', $resume['categories'], 'c-bleu',   'bi-grid-fill',     'bi-folder-fill','index.php?controller=categorie&action=liste'],
    ['Clients',    $resume['clients'],    'c-vert',   'bi-people-fill',   'bi-people-fil-l', null],
    ['Commandes',  $resume['commandes'],  'c-orange', 'bi-cart-fill',     'bi-cart-fill',   'index.php?controller=commande&action=liste'],
];
?>

<!-- Titre + date -->
<div class="page-head">
    <div class="d-flex align-items-center gap-3">
        <span class="page-icon"><i class="bi bi-bar-chart-fill"></i></span>
        <div>
            <h1>Tableau de bord</h1>
            <p>Vue d'ensemble de votre boutique</p>
        </div>
    </div>
    <span class="date-chip"><i class="bi bi-calendar3"></i> <?= date('d/m/Y') ?></span>
</div>

<!-- 4 cartes de statistiques -->
<div class="row g-3 mb-4">
    <?php foreach ($cartes as [$libelle, $valeur, $couleur, $icone, $deco, $lien]): ?>
        <div class="col-6 col-xl-3">
            <div class="stat-card <?= $couleur ?>">
                <i class="bi <?= $icone ?> stat-icon"></i>
                <div>
                    <div class="stat-label"><?= $libelle ?></div>
                    <div class="stat-value"><?= $valeur ?></div>
                    <?php if ($lien): ?>
                        <a href="<?= $lien ?>" class="stat-link stretched-link">Voir →</a>
                    <?php endif; ?>
                </div>
                <i class="bi <?= $deco ?> stat-deco"></i>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Chiffre d'affaires + commandes en attente -->
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="panel ca-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="ca-label"><i class="bi bi-graph-up-arrow"></i> Chiffre d'affaires (commandes validées et livrées)</div>
                    <div class="ca-value"><?= number_format($resume['chiffre_affaires'], 2, ',', ' ') ?> DT</div>
                </div>
                <span class="ca-chip">7 derniers jours</span>
            </div>
            <div class="ca-chart"><canvas id="graphe-ca"></canvas></div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="panel attente-card">
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-hourglass-split attente-icon"></i>
                <h5 class="mb-0">Commandes en attente de validation</h5>
            </div>
            <div class="attente-value"><?= $resume['en_attente'] ?></div>
            <a href="index.php?controller=commande&action=liste" class="stat-link">Voir les commandes →</a>
            <i class="bi bi-clipboard-check-fill attente-deco"></i>
        </div>
    </div>
</div>

<!-- Stock faible + dernières commandes -->
<div class="row g-3">
    <div class="col-lg-5">
        <div class="panel h-100">
            <div class="panel-head">
                <h5><i class="bi bi-exclamation-triangle-fill text-warning"></i> Stock faible (≤ 5)</h5>
                <a href="index.php?controller=produit&action=liste">Voir tout →</a>
            </div>
            <?php if (empty($stockFaible)): ?>
                <div class="panel-vide"><i class="bi bi-check-circle-fill text-success"></i> Tous les stocks sont suffisants</div>
            <?php else: ?>
                <?php foreach ($stockFaible as $p): ?>
                    <a href="index.php?controller=produit&action=modifier&reference=<?= (int) $p['reference'] ?>"
                       class="stock-ligne">
                        <?php if ($p['photo']): ?>
                            <img src="public/uploads/<?= htmlspecialchars($p['photo']) ?>" alt="">
                        <?php else: ?>
                            <span class="stock-noimg"><i class="bi bi-image"></i></span>
                        <?php endif; ?>
                        <span class="flex-grow-1"><?= htmlspecialchars($p['designation']) ?></span>
                        <span class="badge <?= $p['quantite_stock'] == 0 ? 'bg-danger' : 'badge-jaune' ?>">
                            <?= $p['quantite_stock'] == 0 ? 'Rupture' : (int) $p['quantite_stock'] . ' restant(s)' ?>
                        </span>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="panel h-100">
            <div class="panel-head">
                <h5><i class="bi bi-check-circle-fill text-success"></i> Dernières commandes</h5>
                <a href="index.php?controller=commande&action=liste">Voir tout →</a>
            </div>
            <?php if (empty($commandes)): ?>
                <div class="panel-vide"><i class="bi bi-box-seam-fill"></i> Aucune commande pour le moment.</div>
            <?php else: ?>
                <table class="table table-sm align-middle mb-0">
                    <thead><tr><th>N°</th><th>Client</th><th>Date</th><th>Total</th><th>Statut</th></tr></thead>
                    <tbody>
                    <?php foreach ($commandes as $c): ?>
                        <tr>
                            <td>#<?= (int) $c['id'] ?></td>
                            <td><?= htmlspecialchars($c['prenom'] . ' ' . $c['nom']) ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($c['date_commande'])) ?></td>
                            <td><?= number_format($c['total'], 2, ',', ' ') ?> DT</td>
                            <td><span class="badge bg-<?= $couleurStatut[$c['statut']] ?? 'secondary' ?>">
                                <?= htmlspecialchars($c['statut']) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Chart.js : la librairie qui dessine le graphique -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
// PHP envoie les données au JavaScript avec json_encode()
const labels  = <?= json_encode($ca['labels']) ?>;
const valeurs = <?= json_encode($ca['valeurs']) ?>;

new Chart(document.getElementById('graphe-ca'), {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            data: valeurs,
            borderColor: '#ffffff',
            backgroundColor: 'rgba(255,255,255,.18)',
            fill: true,            // colorie sous la courbe
            tension: 0.4,          // courbe arrondie
            pointBackgroundColor: '#ffffff',
            pointRadius: 4,
        }]
    },
    options: {
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: c => c.parsed.y.toFixed(2) + ' DT' } }
        },
        scales: {
            x: { grid: { display: false }, ticks: { color: 'rgba(255,255,255,.85)' } },
            y: { display: false, beginAtZero: true }
        }
    }
});
</script>