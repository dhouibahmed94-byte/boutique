<?php
class Cart extends Model
{
    // Contenu du panier d'un utilisateur, avec le nom, le prix et la photo de chaque article
    public function contenu(int $utilisateurId): array
    {
        $stmt = $this->db->prepare(
            'SELECT pa.id, pa.produit_id, pa.taille, pa.quantite,
                    p.nom, p.prix, p.image
             FROM panier pa
             JOIN produits p ON p.id = pa.produit_id
             WHERE pa.utilisateur_id = :uid
             ORDER BY pa.id'
        );
        $stmt->execute([':uid' => $utilisateurId]);
        return $stmt->fetchAll();
    }

    // Nombre total d'articles (pour le compteur du menu)
    public function nombre(int $utilisateurId): int
    {
        $stmt = $this->db->prepare(
            'SELECT COALESCE(SUM(quantite), 0) FROM panier WHERE utilisateur_id = :uid'
        );
        $stmt->execute([':uid' => $utilisateurId]);
        return (int) $stmt->fetchColumn();
    }

    // Montant total du panier
    public function total(int $utilisateurId): float
    {
        $stmt = $this->db->prepare(
            'SELECT COALESCE(SUM(p.prix * pa.quantite), 0)
             FROM panier pa
             JOIN produits p ON p.id = pa.produit_id
             WHERE pa.utilisateur_id = :uid'
        );
        $stmt->execute([':uid' => $utilisateurId]);
        return (float) $stmt->fetchColumn();
    }

    // Stock disponible pour un produit dans une taille donnée
    public function stock(int $produitId, string $taille): int
    {
        $stmt = $this->db->prepare(
            'SELECT quantite FROM tailles_stock WHERE produit_id = :pid AND taille = :taille'
        );
        $stmt->execute([':pid' => $produitId, ':taille' => $taille]);
        return (int) $stmt->fetchColumn();
    }

    // Quantité déjà présente dans le panier pour ce produit et cette taille
    public function quantiteDans(int $utilisateurId, int $produitId, string $taille): int
    {
        $stmt = $this->db->prepare(
            'SELECT quantite FROM panier
             WHERE utilisateur_id = :uid AND produit_id = :pid AND taille = :taille'
        );
        $stmt->execute([':uid' => $utilisateurId, ':pid' => $produitId, ':taille' => $taille]);
        return (int) $stmt->fetchColumn();
    }

    // Ajoute au panier, ou augmente la quantité si l'article y est déjà
    public function ajouter(int $utilisateurId, int $produitId, string $taille, int $quantite): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO panier (utilisateur_id, produit_id, taille, quantite)
             VALUES (:uid, :pid, :taille, :qte)
             ON DUPLICATE KEY UPDATE quantite = quantite + VALUES(quantite)'
        );
        $stmt->execute([
            ':uid'    => $utilisateurId,
            ':pid'    => $produitId,
            ':taille' => $taille,
            ':qte'    => $quantite,
        ]);
    }

    // Change la quantité d'une ligne, uniquement si elle appartient à cet utilisateur
    public function modifier(int $utilisateurId, int $ligneId, int $quantite): void
    {
        $stmt = $this->db->prepare(
            'UPDATE panier SET quantite = :qte WHERE id = :id AND utilisateur_id = :uid'
        );
        $stmt->execute([':qte' => $quantite, ':id' => $ligneId, ':uid' => $utilisateurId]);
    }

    // Supprime une ligne, uniquement si elle appartient à cet utilisateur
    public function supprimer(int $utilisateurId, int $ligneId): void
    {
        $stmt = $this->db->prepare('DELETE FROM panier WHERE id = :id AND utilisateur_id = :uid');
        $stmt->execute([':id' => $ligneId, ':uid' => $utilisateurId]);
    }
        // Une ligne du panier, uniquement si elle appartient à cet utilisateur
    public function ligne(int $utilisateurId, int $ligneId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT produit_id, taille FROM panier WHERE id = :id AND utilisateur_id = :uid'
        );
        $stmt->execute([':id' => $ligneId, ':uid' => $utilisateurId]);
        $ligne = $stmt->fetch();
        return $ligne ?: null;
    }
}