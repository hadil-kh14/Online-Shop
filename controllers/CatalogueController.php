<?php
class CatalogueController extends Controller
{
    private ProduitModel $produitModel;
    private CategorieModel $categorieModel;

    // PAS de requireAdmin() ici : ces pages sont publiques
    public function __construct()
    {
        $this->produitModel = new ProduitModel();
        $this->categorieModel = new CategorieModel();
    }

    // ?controller=catalogue&action=index  (+ &categorie=2 en option)
    public function index(): void
    {
        $codeCategorie = isset($_GET['categorie']) ? (int) $_GET['categorie'] : null;
        $categorieActive = $codeCategorie ? $this->categorieModel->find($codeCategorie) : null;

        // Catégorie inconnue dans l'URL : on affiche tout
        if ($codeCategorie && !$categorieActive) {
            $codeCategorie = null;
        }

        $this->render('catalogue/index', [
            'titre'           => $categorieActive['nom'] ?? 'Catalogue',
            'produits'        => $this->produitModel->findDisponibles($codeCategorie),
            'categories'      => $this->categorieModel->findAll(),
            'categorieActive' => $categorieActive,
        ]);
    }

    // ?controller=catalogue&action=detail&reference=3
    public function detail(): void
    {
        $reference = (int) ($_GET['reference'] ?? 0);
        $produit = $this->produitModel->findDetail($reference);

        // Produit inexistant, ou masqué par l'admin
        if (!$produit || !$produit['disponible']) {
            $this->flash('warning', "Ce produit n'est pas disponible.");
            $this->redirect('index.php?controller=catalogue&action=index');
        }

        $similaires = $produit['code_categorie']
            ? $this->produitModel->findSimilaires((int) $produit['code_categorie'], $reference)
            : [];

        $this->render('catalogue/detail', [
            'titre'      => $produit['designation'],
            'produit'    => $produit,
            'similaires' => $similaires,
        ]);
    }
}