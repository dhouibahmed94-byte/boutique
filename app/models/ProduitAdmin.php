<?php
class ProduitAdmin extends Model
{
    // Tous les produits, y compris les masqués, avec le nom de leur catégorie
    public function tous(): array
    {
        return $this->db->query(
            'SELECT p.id, p.nom, p.prix, p.image, p.actif, c.nom AS categorie_nom
             FROM produits p
             JOIN categories c ON c.id = p.categorie_id
             ORDER BY p.id DESC'
        )->fetchAll();
    }

    // Un produit, sans filtre sur "actif"
    public function parId(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM produits WHERE id = :id');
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

    // Crée un produit (si $id est null) ou modifie le produit existant.
    // Les tailles sont remplacées par la liste envoyée. Renvoie l'identifiant du produit.
    public function enregistrer(?int $id, array $v, array $tailles): int
    {
        $this->db->beginTransaction();
        try {
            $params = [
                ':cat'         => $v['categorie_id'],
                ':nom'         => $v['nom'],
                ':description' => $v['description'] !== '' ? $v['description'] : null,
                ':prix'        => $v['prix'],
                ':image'       => $v['image'] !== '' ? $v['image'] : null,
                ':actif'       => $v['actif'] ? 1 : 0,
            ];

            if ($id === null) {
                $stmt = $this->db->prepare(
                    'INSERT INTO produits (categorie_id, nom, description, prix, image, actif)
                     VALUES (:cat, :nom, :description, :prix, :image, :actif)'
                );
                $stmt->execute($params);
                $id = (int) $this->db->lastInsertId();
            } else {
                $params[':id'] = $id;
                $stmt = $this->db->prepare(
                    'UPDATE produits
                     SET categorie_id = :cat, nom = :nom, description = :description,
                         prix = :prix, image = :image, actif = :actif
                     WHERE id = :id'
                );
                $stmt->execute($params);
            }

            // Remplace les tailles par la liste du formulaire
            $this->db->prepare('DELETE FROM tailles_stock WHERE produit_id = :id')
                     ->execute([':id' => $id]);

            $ajout = $this->db->prepare(
                'INSERT INTO tailles_stock (produit_id, taille, quantite)
                 VALUES (:pid, :taille, :qte)'
            );
            foreach ($tailles as $t) {
                $ajout->execute([
                    ':pid'    => $id,
                    ':taille' => $t['taille'],
                    ':qte'    => $t['quantite'],
                ]);
            }

            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // Affiche ou masque le produit sur le site (sans le supprimer)
    public function basculerActif(int $id): void
    {
        $this->db->prepare('UPDATE produits SET actif = 1 - actif WHERE id = :id')
                 ->execute([':id' => $id]);
    }
        // Photos d'un produit : tableau face => nom du fichier
    public function photos(int $id): array
    {
        $stmt = $this->db->prepare('SELECT face, fichier FROM photos_produit WHERE produit_id = :id');
        $stmt->execute([':id' => $id]);

        $resultat = [];
        foreach ($stmt->fetchAll() as $ligne) {
            $resultat[$ligne['face']] = $ligne['fichier'];
        }
        return $resultat;
    }

    // Enregistre ou remplace la photo d'une face
    public function enregistrerPhoto(int $id, string $face, string $fichier): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO photos_produit (produit_id, face, fichier)
             VALUES (:pid, :face, :fichier)
             ON DUPLICATE KEY UPDATE fichier = VALUES(fichier)'
        );
        $stmt->execute([':pid' => $id, ':face' => $face, ':fichier' => $fichier]);
    }
}