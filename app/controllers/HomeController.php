<?php
class HomeController extends Controller
{
    // URL : /boutique/public/
    public function index(): void
    {
        $this->render('home/index', [
            'titre'      => 'Accueil',
            'categories' => $this->model('Category')->tous(),
            'nouveautes' => array_slice($this->model('Product')->tous(), 0, 4),
        ]);
    }
}