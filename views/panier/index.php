<link rel="stylesheet" href="public/css/commandes.css">

<h2 class="page-titre">🛒 Mon panier</h2>

<!-- Le contenu est dessiné par public/js/panier.js à partir de api/panier.php -->
<div id="panier-contenu" data-connecte="<?= !empty($connecte) ? '1' : '0' ?>">
  <div class="panier-vide">Chargement…</div>
</div>
