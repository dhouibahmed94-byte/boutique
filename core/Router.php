<?php
class Router
{
    public function run(): void
    {
        // Exemple : "product/afficher/2" → ["product", "afficher", "2"]
        $url = trim($_GET['url'] ?? '', '/');
        $segments = $url === '' ? [] : explode('/', $url);

        // Contrôleur par défaut : HomeController, méthode index
        $nomControleur = empty($segments[0]) ? 'Home' : ucfirst($segments[0]);
        $methode       = $segments[1] ?? 'index';
        $parametres    = array_slice($segments, 2);

        $classe = $nomControleur . 'Controller';

        if (!class_exists($classe)) {
            $this->pageIntrouvable();
            return;
        }

        $controleur = new $classe();

        // Seules les méthodes publiques, appelables depuis l'URL, sont accessibles.
        // Les méthodes magiques (__construct, __destruct...) sont exclues.
        if (str_starts_with($methode, '__') || !is_callable([$controleur, $methode])) {
            $this->pageIntrouvable();
            return;
        }

        call_user_func_array([$controleur, $methode], $parametres);
    }

    private function pageIntrouvable(): void
    {
        http_response_code(404);
        echo '<h1>Page introuvable</h1>';
    }
}