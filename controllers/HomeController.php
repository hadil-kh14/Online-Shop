<?php
class HomeController extends Controller
{
    public function index(): void
    {
        $produitModel = new ProduitModel();

        $this->render('home/index', [
            'titre'      => 'Accueil',
            'promos'     => $produitModel->findPromos(4),
            'nouveautes' => $produitModel->findNouveautes(8),
            'categories' => (new CategorieModel())->findAll(),
        ]);
    }
}