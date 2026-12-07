// Panier : bouton "Ajouter au panier", compteur navbar, page panier, toasts.
(function () {
  const API = 'api/panier.php';

  const esc = (s) => String(s).replace(/[&<>"']/g, (c) =>
    ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const dt = (n) => Number(n).toFixed(2).replace('.', ',') + ' DT';

  // ---------- Toast Bootstrap ----------
  function toast(message, type) {
    let box = document.getElementById('toast-box');
    if (!box) {
      box = document.createElement('div');
      box.id = 'toast-box';
      box.className = 'toast-container position-fixed bottom-0 end-0 p-3';
      document.body.appendChild(box);
    }
    const el = document.createElement('div');
    el.className = 'toast align-items-center text-bg-' + (type || 'success') + ' border-0';
    el.innerHTML = '<div class="d-flex"><div class="toast-body">' + esc(message) +
      '</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>';
    box.appendChild(el);
    const t = new bootstrap.Toast(el, { delay: 2500 });
    el.addEventListener('hidden.bs.toast', () => el.remove());
    t.show();
  }

  // ---------- Appels API ----------
  async function appel(payload) {
    const opts = payload
      ? { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(payload) }
      : {};
    try {
      const r = await fetch(API, opts);
      return await r.json();
    } catch (e) {
      return { success: false, message: 'Erreur réseau.' };
    }
  }

  function majCompteur(count) {
    const badge = document.getElementById('cart-count');
    if (badge) {
      badge.textContent = count;
      badge.classList.toggle('d-none', count === 0);
    }
  }

  // ---------- Bouton "Ajouter au panier" (cartes produits) ----------
  document.addEventListener('click', async (e) => {
    const btn = e.target.closest('.btn-ajouter-panier');
    if (!btn) return;
    e.preventDefault();
    const rep = await appel({ action: 'add', reference: btn.dataset.reference, quantite: 1 });
    if (rep.data) majCompteur(rep.data.count);
    toast(rep.message, rep.success ? 'success' : 'danger');
  });

  // ---------- Page panier ----------
  const zone = document.getElementById('panier-contenu');

  function afficher(data) {
    majCompteur(data.count);
    if (!zone) return;

    if (!data.lignes.length) {
      zone.innerHTML = '<div class="panier-vide">Votre panier est vide.<br>' +
        '<a class="btn btn-primary mt-3" href="index.php">Continuer mes achats</a></div>';
      return;
    }

    const connecte = zone.dataset.connecte === '1';
    const lignes = data.lignes.map((l) => `
      <tr>
        <td style="width:70px">${l.photo
          ? `<img src="public/uploads/${esc(l.photo)}" class="img-thumbnail" alt="">` : ''}</td>
        <td>${esc(l.designation)}</td>
        <td class="text-nowrap">${dt(l.prix_unitaire)}</td>
        <td style="width:110px">
          <input type="number" class="form-control form-control-sm input-qte"
                 min="1" max="${l.stock}" value="${l.quantite}" data-reference="${l.reference}">
        </td>
        <td class="text-nowrap fw-bold">${dt(l.sous_total)}</td>
        <td><button class="btn btn-sm btn-outline-danger btn-suppr" data-reference="${l.reference}">✕</button></td>
      </tr>`).join('');

    const bouton = connecte
      ? `<form method="post" action="index.php?controller=panier&action=valider">
           <button class="btn btn-primary btn-lg">Valider la commande</button></form>`
      : `<a class="btn btn-primary btn-lg" href="index.php?controller=client&action=login">
           Se connecter pour commander</a>`;

    zone.innerHTML = `
      <div class="table-responsive">
        <table class="table align-middle panier-table">
          <thead><tr><th></th><th>Produit</th><th>Prix</th><th>Quantité</th><th>Montant</th><th></th></tr></thead>
          <tbody>${lignes}</tbody>
        </table>
      </div>
      <div class="d-flex justify-content-between align-items-center">
        <button class="btn btn-outline-secondary btn-vider">Vider le panier</button>
        <div class="text-end">
          <div class="panier-total mb-2">Total : <strong>${dt(data.total)}</strong></div>
          ${bouton}
        </div>
      </div>`;
  }

  async function agir(payload) {
    const rep = await appel(payload);
    if (rep.data) afficher(rep.data);
    if (rep.message) toast(rep.message, rep.success ? 'success' : 'danger');
  }

  if (zone) {
    zone.addEventListener('change', (e) => {
      if (e.target.classList.contains('input-qte')) {
        agir({ action: 'update', reference: e.target.dataset.reference, quantite: e.target.value });
      }
    });
    zone.addEventListener('click', (e) => {
      const suppr = e.target.closest('.btn-suppr');
      if (suppr) agir({ action: 'remove', reference: suppr.dataset.reference });
      if (e.target.closest('.btn-vider')) agir({ action: 'clear' });
    });
  }

  // ---------- Chargement initial ----------
  appel().then((rep) => { if (rep.data) afficher(rep.data); });
})();
