<?php
class HomeController extends Controller
{
    public function index(): void
    {
        $this->render('home/index', ['titre' => 'Accueil']);
    }
}