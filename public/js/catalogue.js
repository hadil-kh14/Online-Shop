(function () {
    'use strict';   // active un mode plus strict : il signale des erreurs de code courantes

    // ============ 1. LES ÉLÉMENTS DE LA PAGE ============
    const grille      = document.getElementById('grille-produits');
    if (!grille) return;                                   // pas sur la bonne page : on s'arrête

    const champQ      = document.getElementById('f-q');
    const champMin    = document.getElementById('f-min');
    const champMax    = document.getElementById('f-max');
    const champTri    = document.getElementById('f-tri');
    const casePromo   = document.getElementById('f-promo');
    const btnReset    = document.getElementById('f-reset');
    const alerte      = document.getElementById('f-alerte');
    const compteur    = document.getElementById('compteur');
    const titre       = document.getElementById('titre-catalogue');
    const description = document.getElementById('desc-categorie');
    const messageVide = document.getElementById('message-vide');
    const liensCat    = [...document.querySelectorAll('.cat-lien')];

    // La catégorie actuellement choisie ("" = toutes)
    const lienActif = liensCat.find(l => l.classList.contains('active'));
    let categorie   = lienActif ? lienActif.dataset.categorie : '';

    let minuteur = null;     // sert à attendre 300 ms (debounce)
    let requete  = null;     // sert à annuler la requête précédente

    // ============ 2. OUTILS ============

    // Protège contre l'injection de HTML (faille XSS), comme htmlspecialchars() en PHP
    function echapper(texte) {
        const remplacements = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };
        return String(texte ?? '').replace(/[&<>"']/g, c => remplacements[c]);
    }

    // 1250 → "1 250,00"  (comme number_format en PHP)
    function argent(nombre) {
        return Number(nombre).toLocaleString('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    // ============ 3. FABRIQUER LA CARTE D'UN PRODUIT ============
    // Doit rester IDENTIQUE à views/partials/carte_produit.php
    function carteHtml(p) {
        const detail    = 'index.php?controller=catalogue&action=detail&reference=' + p.reference;
        const reduction = p.en_promo ? Math.round(100 - p.prix_promo * 100 / p.prix) : 0;

        const photo = p.photo
            ? `<img src="${echapper(p.photo)}" alt="${echapper(p.designation)}" style="object-fit:cover">`
            : `<div class="d-flex align-items-center justify-content-center text-muted">Pas de photo</div>`;

        return `
        <div class="col">
          <div class="card h-100 border-0 shadow-sm carte-produit">
            <a href="${detail}" class="position-relative d-block">
              <div class="ratio ratio-1x1 bg-light rounded-top overflow-hidden">${photo}</div>
              ${p.en_promo ? `<span class="badge bg-danger position-absolute top-0 start-0 m-2 fs-6">-${reduction} %</span>` : ''}
              ${!p.en_stock ? '<span class="badge bg-dark position-absolute top-0 end-0 m-2">Rupture</span>' : ''}
            </a>
            <div class="card-body d-flex flex-column">
              <small class="text-muted">${echapper(p.categorie ? p.categorie.nom : '')}</small>
              <h6 class="card-title mt-1">
                <a href="${detail}" class="text-reset text-decoration-none">${echapper(p.designation)}</a>
              </h6>
              <div class="mt-auto">
                <span class="fs-5 fw-bold ${p.en_promo ? 'text-danger' : ''}">${argent(p.prix_final)} DT</span>
                ${p.en_promo ? `<del class="text-muted small ms-1">${argent(p.prix)}</del>` : ''}
                <button type="button" class="btn btn-warning w-100 mt-2 btn-ajouter-panier"
                        data-reference="${p.reference}" ${p.en_stock ? '' : 'disabled'}>
                  ${p.en_stock ? '🛒 Ajouter au panier' : 'Indisponible'}
                </button>
              </div>
            </div>
          </div>
        </div>`;
    }

    // ============ 4. LIRE LES FILTRES → PARAMÈTRES D'URL ============
    function construireParametres() {
        const params = new URLSearchParams();          // fabrique "q=robe&promo=1..." proprement

        if (champQ.value.trim() !== '')  params.set('q', champQ.value.trim());
        if (categorie !== '')            params.set('categorie', categorie);
        if (casePromo.checked)           params.set('promo', '1');
        if (champMin.value !== '')       params.set('prix_min', champMin.value);
        if (champMax.value !== '')       params.set('prix_max', champMax.value);
        if (champTri.value !== 'nouveautes') params.set('tri', champTri.value);

        return params;
    }

    // ============ 5. AFFICHER LES RÉSULTATS ============
    function afficher(produits) {
        grille.innerHTML = produits.map(carteHtml).join('');   // une carte par produit, collées ensemble
        compteur.textContent = produits.length + ' produit(s)';
        messageVide.querySelector('span').textContent = 'Aucun produit ne correspond à votre recherche.';
        messageVide.hidden = produits.length > 0;
    }

    function afficherErreur(message) {
        grille.innerHTML = '';
        compteur.textContent = '';
        messageVide.querySelector('span').textContent = message;
        messageVide.hidden = false;
    }

    // ============ 6. LA RECHERCHE ELLE-MÊME ============
    async function chercher() {
        // Vérification : le prix min ne doit pas dépasser le prix max
        const min = parseFloat(champMin.value);
        const max = parseFloat(champMax.value);
        if (!isNaN(min) && !isNaN(max) && min > max) {
            alerte.textContent = 'Le prix minimum doit être inférieur au prix maximum.';
            alerte.hidden = false;
            return;
        }
        alerte.hidden = true;

        const params = construireParametres();

        // On annule la requête précédente (si elle n'est pas finie) et on en lance une nouvelle
        if (requete) requete.abort();
        const controleur = new AbortController();
        requete = controleur;

        grille.classList.add('grille-chargement');            // la grille devient semi-transparente

        try {
            const reponse  = await fetch('api/produits.php?' + params, { signal: controleur.signal });
            const resultat = await reponse.json();             // transforme le JSON en objet JavaScript

            if (!resultat.success) throw new Error(resultat.message);   // ex. erreur 400 de l'API
            afficher(resultat.data);

            // Mettre à jour l'adresse du navigateur : on peut copier/partager le lien filtré
            const texte = params.toString();
            history.replaceState(null, '', 'index.php?controller=catalogue&action=index' + (texte ? '&' + texte : ''));

        } catch (erreur) {
            if (erreur.name === 'AbortError') return;          // requête annulée volontairement : normal
            afficherErreur('Impossible de charger les produits. Réessayez dans un instant.');
            console.error(erreur);                              // le détail, visible dans F12
        } finally {
            if (requete === controleur) grille.classList.remove('grille-chargement');
        }
    }

    // Debounce : on attend 300 ms après la DERNIÈRE touche avant de chercher
    function chercherApresPause() {
        clearTimeout(minuteur);
        minuteur = setTimeout(chercher, 300);
    }

    // ============ 7. BRANCHER LES ÉVÉNEMENTS ============
    champQ.addEventListener('input', chercherApresPause);       // à chaque lettre tapée
    champMin.addEventListener('input', chercherApresPause);
    champMax.addEventListener('input', chercherApresPause);
    champTri.addEventListener('change', chercher);              // une liste : réaction immédiate
    casePromo.addEventListener('change', chercher);

    // Clic sur une catégorie : on ne recharge pas la page
    liensCat.forEach(lien => {
        lien.addEventListener('click', event => {
            event.preventDefault();                              // annule la navigation normale du lien
            categorie = lien.dataset.categorie;
            liensCat.forEach(l => l.classList.toggle('active', l === lien));
            titre.textContent       = lien.dataset.nom;
            description.textContent = lien.dataset.description;
            chercher();
        });
    });

    btnReset.addEventListener('click', () => {
        champQ.value = champMin.value = champMax.value = '';
        champTri.value = 'nouveautes';
        casePromo.checked = false;
        categorie = '';
        liensCat.forEach((l, i) => l.classList.toggle('active', i === 0));   // le 1er lien = "Tous"
        titre.textContent = 'Catalogue';
        description.textContent = '';
        chercher();
    });

    // ============ 8. AU CHARGEMENT : relire les filtres de l'adresse (lien partagé / F5) ============
    const url = new URLSearchParams(location.search);
    champQ.value      = url.get('q') ?? '';
    champMin.value    = url.get('prix_min') ?? '';
    champMax.value    = url.get('prix_max') ?? '';
    champTri.value    = url.get('tri') ?? 'nouveautes';
    casePromo.checked = url.get('promo') === '1';

    // Si l'adresse contenait des filtres que PHP ne gère pas, on lance la recherche tout de suite
    if (url.has('q') || url.has('prix_min') || url.has('prix_max') || url.has('tri') || url.has('promo')) {
        chercher();
    }
})();