<?php
class ProductController extends Controller
{
    // URL : /boutique/public/product
    // Filtre : /boutique/public/product?categorie=homme
    public function index(): void
    {
        $slug     = $_GET['categorie'] ?? null;
        $modele   = $this->model('Product');
        $produits = $modele->tous($slug);

        // Ajoute les faces (avant, arrière...) à chaque produit
        foreach ($produits as $i => $p) {
            $produits[$i]['faces'] = $modele->faces((int) $p['id'], $p['image']);
        }

        $this->render('product/index', [
            'titre'           => 'Catalogue',
            'categories'      => $this->model('Category')->tous(),
            'produits'        => $produits,
            'categorieActive' => $slug,
        ]);
    }

    // URL : /boutique/public/product/afficher/2
    public function afficher(string $id = ''): void
    {
        $modele  = $this->model('Product');
        $produit = $modele->parId((int) $id);

        if ($produit === null) {
            http_response_code(404);
            echo '<h1>Produit introuvable</h1>';
            return;
        }

        $this->render('product/show', [
            'titre'   => $produit['nom'],
            'produit' => $produit,
            'tailles' => $modele->tailles((int) $id),
        ]);
    }
}