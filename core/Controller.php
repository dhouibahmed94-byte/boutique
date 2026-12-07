<?php
abstract class Controller
{
    // Charge un modèle, par exemple : $this->model('Product')
    protected function model(string $nom): object
    {
        return new $nom();
    }

    // Affiche une vue en lui passant les données sous forme de variables
    protected function render(string $vue, array $donnees = []): void
    {
        extract($donnees);
        require __DIR__ . '/../app/views/' . $vue . '.php';
    }

    // Répond en JSON (utilisé plus tard par le panier dynamique)
    protected function json(array $donnees): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($donnees, JSON_UNESCAPED_UNICODE);
        exit;
    }

    // Redirige vers une URL du site
    protected function redirect(string $chemin): void
    {
        header('Location: /boutique/public/' . ltrim($chemin, '/'));
        exit;
    }
}