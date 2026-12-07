<?php
class Product extends Model
{
    // Liste des produits actifs, filtrable par slug de catégorie
    public function tous(?string $slugCategorie = null): array
    {
        $sql = 'SELECT p.*, c.nom AS categorie_nom
                FROM produits p
                JOIN categories c ON c.id = p.categorie_id
                WHERE p.actif = 1';
        $params = [];

        if ($slugCategorie !== null && $slugCategorie !== '') {
            $sql .= ' AND c.slug = :slug';
            $params[':slug'] = $slugCategorie;
        }

        $sql .= ' ORDER BY p.id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Un produit précis, ou null s'il n'existe pas
    public function parId(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, c.nom AS categorie_nom
             FROM produits p
             JOIN categories c ON c.id = p.categorie_id
             WHERE p.id = :id AND p.actif = 1'
        );
        $stmt->execute([':id' => $id]);
        $produit = $stmt->fetch();
        return $produit ?: null;
    }

    // Tailles et stock d'un produit
    public function tailles(int $id): array
    {
        $stmt = $this->db->prepare(
            'SELECT taille, quantite FROM tailles_stock WHERE produit_id = :id ORDER BY id'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    // Photos des 4 faces d'un produit. Si une face manque, on utilise la photo principale.
    public function faces(int $id, ?string $imageDefaut): array
    {
        $defaut = $imageDefaut ?: 'placeholder.jpg';
        $faces = [
            'avant'   => $defaut,
            'droite'  => $defaut,
            'arriere' => $defaut,
            'gauche'  => $defaut,
        ];

        $stmt = $this->db->prepare(
            'SELECT face, fichier FROM photos_produit WHERE produit_id = :id'
        );
        $stmt->execute([':id' => $id]);

        foreach ($stmt->fetchAll() as $ligne) {
            if (isset($faces[$ligne['face']])) {
                $faces[$ligne['face']] = $ligne['fichier'];
            }
        }

        return $faces;
    }
}