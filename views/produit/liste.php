<?php
// ----- Chiffres des 4 mini-cartes -----
$total     = count($produits);
$nbPromo   = count(array_filter($produits, fn($p) => $p['en_promo']));
$nbFaible  = count(array_filter($produits, fn($p) => $p['quantite_stock'] <= 5));
$nbEnStock = $total - $nbFaible;

// [valeur, libellé, classe de couleur, icône, grande icône en fond]
$resume = [
    [$total,     'Total produits', 'c-violet', 'bi-box-seam-fill',            'bi-box-seam-fill'],
    [$nbEnStock, 'En stock',       'c-vert',   'bi-tag-fill',                 'bi-bag-check-fill'],
    [$nbFaible,  'Stock faible',   'c-rouge',  'bi-exclamation-triangle-fill','bi-exclamation-triangle-fill'],
    [$nbPromo,   'En promotion',   'c-orange', 'bi-percent',                  'bi-percent'],
];
?>

<!-- En-tête de page -->
<div class="page-head">
    <div class="d-flex align-items-center gap-3">
        <span class="page-icon"><i class="bi bi-box-seam-fill"></i></span>
        <div>
            <h1>Produits</h1>
            <p>Gérez les produits de votre boutique</p>
        </div>
    </div>
    <a href="index.php?controller=produit&action=ajouter" class="btn-violet">
        <i class="bi bi-plus-circle"></i> Ajouter un produit
    </a>
</div>

<!-- 4 mini-cartes -->
<div class="row g-3 mb-4">
    <?php foreach ($resume as [$valeur, $libelle, $couleur, $icone, $deco]): ?>
        <div class="col-6 col-xl-3">
            <div class="mini-stat <?= $couleur ?>">
                <i class="bi <?= $icone ?> mini-icon"></i>
                <div>
                    <div class="mini-num"><?= $valeur ?></div>
                    <div class="mini-label"><?= $libelle ?></div>
                </div>
                <i class="bi <?= $deco ?> mini-deco"></i>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="panel panel-table p-0">
<?php if (empty($produits)): ?>
    <div class="panel-vide m-4"><i class="bi bi-box-seam"></i> Aucun produit pour le moment.</div>
<?php else: ?>

    <!-- Barre d'outils : nombre par page, catégorie, recherche -->
    <div class="toolbar">
        <label class="toolbar-item">
            Afficher
            <select id="nb-par-page">
                <option value="5">5</option>
                <option value="10" selected>10</option>
                <option value="25">25</option>
                <option value="50">50</option>
            </select>
            éléments
        </label>

        <div class="toolbar-droite">
            <select id="filtre-categorie" class="toolbar-select">
                <option value="">Toutes les catégories</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= (int) $cat['code'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
                <?php endforeach; ?>
            </select>

            <div class="toolbar-search">
                <i class="bi bi-search"></i>
                <input type="text" id="recherche-table" placeholder="Rechercher...">
            </div>
        </div>
    </div>

    <div class="table-responsive">
    <table class="table-modern" id="table-produits">
        <thead>
            <tr>
                <th>Photo</th><th>Réf.</th><th>Désignation</th><th>Catégorie</th>
                <th>Prix</th><th>Stock</th><th>État</th><th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($produits as $p): ?>
            <tr data-categorie="<?= (int) $p['code_categorie'] ?>"
                data-recherche="<?= htmlspecialchars(mb_strtolower(
                    $p['reference'] . ' ' . $p['designation'] . ' ' . ($p['nom_categorie'] ?? ''))) ?>">

                <td>
                    <?php if ($p['photo']): ?>
                        <img src="public/uploads/<?= htmlspecialchars($p['photo']) ?>" alt="" class="prod-thumb">
                    <?php else: ?>
                        <span class="prod-thumb prod-nophoto"><i class="bi bi-image"></i></span>
                    <?php endif; ?>
                </td>

                <td><?= (int) $p['reference'] ?></td>
                <td><strong><?= htmlspecialchars($p['designation']) ?></strong></td>

                <td>
                    <?php if ($p['nom_categorie']): ?>
                        <!-- couleur de la pastille : dépend du code de la catégorie -->
                        <span class="pill pill-<?= (int) $p['code_categorie'] % 6 ?>">
                            <?= htmlspecialchars($p['nom_categorie']) ?>
                        </span>
                    <?php else: ?>
                        <span class="text-muted">—</span>
                    <?php endif; ?>
                </td>

                <td>
                    <?php if ($p['en_promo']): ?>
                        <del class="text-muted small"><?= number_format($p['prix'], 2, ',', ' ') ?></del><br>
                        <strong class="text-danger"><?= number_format($p['prix_promo'], 2, ',', ' ') ?> DT</strong>
                    <?php else: ?>
                        <?= number_format($p['prix'], 2, ',', ' ') ?> DT
                    <?php endif; ?>
                </td>

                <td class="<?= $p['quantite_stock'] <= 5 ? 'text-danger fw-bold' : 'fw-semibold' ?>">
                    <?= (int) $p['quantite_stock'] ?>
                </td>

                <td>
                    <?php if (!$p['disponible']): ?>
                        <span class="etat etat-off"><i class="bi bi-slash-circle-fill"></i> Indisponible</span>
                    <?php elseif ($p['en_promo']): ?>
                        <span class="etat etat-promo"><i class="bi bi-fire"></i> Promo</span>
                    <?php else: ?>
                        <span class="etat etat-ok"><i class="bi bi-check-circle-fill"></i> Disponible</span>
                    <?php endif; ?>
                </td>

                <td class="text-end text-nowrap">
                    <a href="index.php?controller=produit&action=modifier&reference=<?= (int) $p['reference'] ?>"
                       class="btn-soft btn-soft-edit btn-icon" title="Modifier"><i class="bi bi-pencil-fill"></i></a>

                    <form method="post" action="index.php?controller=produit&action=supprimer" class="d-inline"
                          onsubmit="return confirm('Supprimer le produit <?= htmlspecialchars($p['designation'], ENT_QUOTES) ?> ?');">
                        <input type="hidden" name="reference" value="<?= (int) $p['reference'] ?>">
                        <button type="submit" class="btn-soft btn-soft-del btn-icon" title="Supprimer">
                            <i class="bi bi-trash-fill"></i>
                        </button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>

    <div class="table-foot">
        <span id="info-affichage"></span>
        <div class="pager" id="pager"></div>
    </div>

    <script>
    // ===== Filtres + recherche + pagination (dans le navigateur) =====
    const lignes   = [...document.querySelectorAll('#table-produits tbody tr')];
    const topbar   = document.getElementById('recherche-topbar');     // barre du haut (layout)
    const champ    = document.getElementById('recherche-table');      // barre du tableau
    const selCat   = document.getElementById('filtre-categorie');
    const selNb    = document.getElementById('nb-par-page');
    let page  = 1;
    let terme = '';

    function afficher() {
        const cat     = selCat.value;                    // "" = toutes
        const parPage = parseInt(selNb.value, 10);

        // Une ligne est gardée si elle contient le texte ET correspond à la catégorie
        const trouvees = lignes.filter(l =>
            l.dataset.recherche.includes(terme) && (cat === '' || l.dataset.categorie === cat)
        );
        const total   = trouvees.length;
        const nbPages = Math.max(1, Math.ceil(total / parPage));
        if (page > nbPages) page = nbPages;

        const debut = (page - 1) * parPage;
        lignes.forEach(l => l.style.display = 'none');
        trouvees.slice(debut, debut + parPage).forEach(l => l.style.display = '');

        document.getElementById('info-affichage').textContent = total === 0
            ? 'Aucun produit trouvé'
            : `Affichage de ${debut + 1} à ${Math.min(debut + parPage, total)} sur ${total} produits`;

        const pager = document.getElementById('pager');
        pager.innerHTML = '';
        const bouton = (contenu, cible, actif, desactive) => {
            const b = document.createElement('button');
            b.type = 'button';
            b.innerHTML = contenu;
            b.className = 'pager-btn' + (actif ? ' active' : '');
            b.disabled = desactive;
            b.addEventListener('click', () => { page = cible; afficher(); });
            pager.appendChild(b);
        };
        bouton('<i class="bi bi-chevron-left"></i>', page - 1, false, page === 1);
        for (let i = 1; i <= nbPages; i++) bouton(i, i, i === page, false);
        bouton('<i class="bi bi-chevron-right"></i>', page + 1, false, page === nbPages);
    }

    // Les deux barres de recherche (haut de page et tableau) restent synchronisées
    function chercher(valeur, source) {
        terme = valeur.trim().toLowerCase();
        page = 1;
        if (topbar && source !== topbar) topbar.value = valeur;
        if (source !== champ) champ.value = valeur;
        afficher();
    }
    if (topbar) topbar.addEventListener('input', e => chercher(e.target.value, topbar));
    champ.addEventListener('input', e => chercher(e.target.value, champ));
    selCat.addEventListener('change', () => { page = 1; afficher(); });
    selNb.addEventListener('change',  () => { page = 1; afficher(); });

    afficher();
    </script>

<?php endif; ?>
</div>