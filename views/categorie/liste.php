<?php
// Icône de chaque catégorie, choisie d'après son nom (mot-clé → icône)
$motsCles = [
    'robe'       => 'bi-person-standing-dress',
    'ensemble'   => 'bi-person-standing-dress',
    'hijab'      => 'bi-person-circle',
    'tunique'    => 'bi-person-standing',
    'accessoire' => 'bi-bag-fill',
    'sac'        => 'bi-bag-fill',
    'bijou'      => 'bi-gem',
];
$iconeDe = function (string $nom) use ($motsCles): string {
    $nom = mb_strtolower($nom);
    foreach ($motsCles as $mot => $icone) {
        if (str_contains($nom, $mot)) {      // le nom contient-il ce mot ?
            return $icone;
        }
    }
    return 'bi-tag-fill';                    // icône par défaut
};
?>

<!-- En-tête de page -->
<div class="page-head">
    <div class="d-flex align-items-center gap-3">
        <span class="page-icon"><i class="bi bi-grid-fill"></i></span>
        <div>
            <h1>Catégories</h1>
            <p>Gérez les catégories de votre boutique</p>
        </div>
    </div>
    <a href="index.php?controller=categorie&action=ajouter" class="btn-violet">
        <i class="bi bi-plus-circle"></i> Ajouter une catégorie
    </a>
</div>

<div class="panel panel-table p-0">
<?php if (empty($categories)): ?>
    <div class="panel-vide m-4"><i class="bi bi-grid"></i> Aucune catégorie pour le moment.</div>
<?php else: ?>

    <table class="table-modern" id="table-categories">
        <thead>
            <tr>
                <th style="width:90px">Code</th>
                <th>Nom</th>
                <th>Description</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($categories as $cat): ?>
            <tr data-recherche="<?= htmlspecialchars(mb_strtolower(
                    $cat['code'] . ' ' . $cat['nom'] . ' ' . ($cat['description'] ?? ''))) ?>">
                <td><span class="code-pill"><?= (int) $cat['code'] ?></span></td>
                <td>
                    <div class="d-flex align-items-center gap-3">
                        <span class="cat-tile"><i class="bi <?= $iconeDe($cat['nom']) ?>"></i></span>
                        <strong><?= htmlspecialchars($cat['nom']) ?></strong>
                    </div>
                </td>
                <td class="text-muted"><?= htmlspecialchars($cat['description'] ?? '') ?></td>
                <td class="text-end text-nowrap">
                    <a href="index.php?controller=categorie&action=modifier&code=<?= (int) $cat['code'] ?>"
                       class="btn-soft btn-soft-edit"><i class="bi bi-pencil-fill"></i> Modifier</a>

                    <form method="post" action="index.php?controller=categorie&action=supprimer" class="d-inline"
                          onsubmit="return confirm('Supprimer la catégorie <?= htmlspecialchars($cat['nom'], ENT_QUOTES) ?> ?');">
                        <input type="hidden" name="code" value="<?= (int) $cat['code'] ?>">
                        <button type="submit" class="btn-soft btn-soft-del"><i class="bi bi-trash-fill"></i> Supprimer</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <!-- Pied du tableau : compteur + pagination -->
    <div class="table-foot">
        <span id="info-affichage"></span>
        <div class="pager" id="pager"></div>
    </div>

    <script>
    // ===== Recherche en direct + pagination (tout se passe dans le navigateur) =====
    const lignes   = [...document.querySelectorAll('#table-categories tbody tr')];
    const champ    = document.getElementById('recherche-topbar');   // la barre du layout
    const parPage  = 8;                                              // catégories par page
    let page  = 1;
    let terme = '';

    function afficher() {
        // 1. Garder les lignes qui contiennent le texte tapé
        const trouvees = lignes.filter(l => l.dataset.recherche.includes(terme));
        const total    = trouvees.length;
        const nbPages  = Math.max(1, Math.ceil(total / parPage));
        if (page > nbPages) page = nbPages;

        // 2. Cacher tout, puis montrer seulement les lignes de la page courante
        const debut = (page - 1) * parPage;
        lignes.forEach(l => l.style.display = 'none');
        trouvees.slice(debut, debut + parPage).forEach(l => l.style.display = '');

        // 3. Texte "Affichage de 1 à 5 sur 5 catégories"
        document.getElementById('info-affichage').textContent = total === 0
            ? 'Aucune catégorie trouvée'
            : `Affichage de ${debut + 1} à ${Math.min(debut + parPage, total)} sur ${total} catégories`;

        // 4. Reconstruire les boutons de pagination
        const pager = document.getElementById('pager');
        pager.innerHTML = '';
        const ajouterBouton = (contenu, cible, actif, desactive) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.innerHTML = contenu;
            b.className = 'pager-btn' + (actif ? ' active' : '');
            b.disabled = desactive;
            b.addEventListener('click', () => { page = cible; afficher(); });
            pager.appendChild(b);
        };
        ajouterBouton('<i class="bi bi-chevron-left"></i>', page - 1, false, page === 1);
        for (let i = 1; i <= nbPages; i++) ajouterBouton(i, i, i === page, false);
        ajouterBouton('<i class="bi bi-chevron-right"></i>', page + 1, false, page === nbPages);
    }

    // À chaque lettre tapée dans la barre du haut : on refiltre
    if (champ) {
        champ.addEventListener('input', e => {
            terme = e.target.value.trim().toLowerCase();
            page = 1;
            afficher();
        });
    }
    afficher();   // premier affichage
    </script>

<?php endif; ?>
</div>