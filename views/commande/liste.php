<?php
// Liste des commandes (back office) - même design que les pages Produits / Catégories.
// Attend $commandes : tableau de commandes. Les noms de colonnes sont lus avec des
// alternatives (id/numero, date_commande/date, total/montant_total...) pour s'adapter à la base de Nour.
$commandes = $commandes ?? [];

function cmd($c, array $cles, $defaut = '')
{
    foreach ($cles as $k) {
        if (isset($c[$k]) && $c[$k] !== '') return $c[$k];
    }
    return $defaut;
}
function classeStatut(string $s): array
{
    $s = mb_strtolower($s);
    if (str_contains($s, 'annul'))                              return ['etat-promo', 'Annulée'];
    if (str_contains($s, 'livr'))                               return ['etat-ok', 'Livrée'];
    if (str_contains($s, 'exp') || str_contains($s, 'cours'))   return ['pill-1', ucfirst($s)];
    if (str_contains($s, 'confirm') || str_contains($s, 'valid')) return ['pill-5', ucfirst($s)];
    return ['pill-3', $s !== '' ? ucfirst($s) : 'En attente'];
}
$statuts = [];
foreach ($commandes as $c) { $statuts[cmd($c, ['statut', 'etat'], 'En attente')] = true; }
?>
<style>
    .cmd-total { font-weight: 800; color: var(--c-fonce); }
    .cmd-id    { font-weight: 700; }
    .cmd-client small { display: block; color: #8a8fa3; }
</style>

<div class="panel panel-table">
    <div class="toolbar">
        <div class="toolbar-item">
            Afficher
            <select id="cmd-par-page">
                <option>10</option><option>25</option><option>50</option>
            </select>
            éléments
        </div>
        <div class="toolbar-droite">
            <select id="cmd-statut">
                <option value="">Tous les statuts</option>
                <?php foreach (array_keys($statuts) as $st): ?>
                    <option value="<?= htmlspecialchars(mb_strtolower($st)) ?>"><?= htmlspecialchars($st) ?></option>
                <?php endforeach; ?>
            </select>
            <div class="toolbar-search">
                <i class="bi bi-search"></i>
                <input type="search" id="cmd-recherche" placeholder="Rechercher une commande..." autocomplete="off">
            </div>
        </div>
    </div>

    <table class="table-modern">
        <thead>
            <tr>
                <th>N°</th><th>Date</th><th>Client</th><th>Total</th><th>Statut</th><th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody id="cmd-corps">
            <?php foreach ($commandes as $c):
                $id     = (int) cmd($c, ['id', 'numero', 'num_commande', 'reference'], 0);
                $date   = cmd($c, ['date_commande', 'date', 'created_at']);
                $client = cmd($c, ['client', 'nom_client']);
                if ($client === '') $client = trim(cmd($c, ['prenom']) . ' ' . cmd($c, ['nom']));
                $email  = cmd($c, ['email', 'email_client']);
                $total  = (float) cmd($c, ['total', 'montant_total', 'montant'], 0);
                $statut = (string) cmd($c, ['statut', 'etat'], 'En attente');
                [$cls, $lib] = classeStatut($statut);
            ?>
                <tr data-statut="<?= htmlspecialchars(mb_strtolower($statut)) ?>">
                    <td class="cmd-id">#<?= $id ?></td>
                    <td><?= $date ? htmlspecialchars(date('d/m/Y H:i', strtotime($date))) : '-' ?></td>
                    <td class="cmd-client"><?= htmlspecialchars($client ?: 'Client') ?>
                        <?php if ($email): ?><small><?= htmlspecialchars($email) ?></small><?php endif; ?></td>
                    <td class="cmd-total"><?= number_format($total, 2, ',', ' ') ?> DT</td>
                    <td><span class="pill <?= $cls ?>"><?= htmlspecialchars($lib) ?></span></td>
                    <td class="text-end">
                        <a class="btn-soft btn-soft-edit btn-icon" title="Voir le détail"
                           href="index.php?controller=commande&action=detail&id=<?= $id ?>"><i class="bi bi-eye"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="panel-vide" id="cmd-vide" <?= empty($commandes) ? '' : 'hidden' ?>>
        <i class="bi bi-bag-x"></i>
        <div>Aucune commande pour le moment.</div>
    </div>

    <div class="toolbar">
        <div class="toolbar-item" id="cmd-info"></div>
        <div class="pager" id="cmd-pager"></div>
    </div>
</div>

<script>
// Filtrage + pagination côté navigateur (même principe que les pages Produits / Catégories)
(function () {
    const lignes = Array.from(document.querySelectorAll('#cmd-corps tr'));
    const sel = document.getElementById('cmd-par-page');
    const stat = document.getElementById('cmd-statut');
    const rech = document.getElementById('cmd-recherche');
    const pager = document.getElementById('cmd-pager');
    const info = document.getElementById('cmd-info');
    const vide = document.getElementById('cmd-vide');
    let page = 1;

    function maj() {
        const q = rech.value.trim().toLowerCase();
        const s = stat.value;
        const par = parseInt(sel.value, 10);
        const ok = lignes.filter(l =>
            (!s || l.dataset.statut === s) && (!q || l.textContent.toLowerCase().includes(q)));
        const nb = Math.max(1, Math.ceil(ok.length / par));
        if (page > nb) page = nb;
        lignes.forEach(l => l.hidden = true);
        ok.slice((page - 1) * par, page * par).forEach(l => l.hidden = false);
        vide.hidden = ok.length > 0 || lignes.length === 0 ? true : false;
        info.textContent = ok.length + ' commande(s)';
        let h = `<button class="pager-btn" data-p="${page - 1}" ${page === 1 ? 'disabled' : ''}>‹</button>`;
        for (let i = 1; i <= nb; i++) h += `<button class="pager-btn ${i === page ? 'active' : ''}" data-p="${i}">${i}</button>`;
        h += `<button class="pager-btn" data-p="${page + 1}" ${page === nb ? 'disabled' : ''}>›</button>`;
        pager.innerHTML = h;
    }
    pager.addEventListener('click', e => {
        const b = e.target.closest('button[data-p]');
        if (b && !b.disabled) { page = +b.dataset.p; maj(); }
    });
    [sel, stat].forEach(x => x.addEventListener('change', () => { page = 1; maj(); }));
    rech.addEventListener('input', () => { page = 1; maj(); });
    maj();
})();
</script>