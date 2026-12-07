<?php
class Order extends Model
{
    // Crée la commande et ses lignes à partir du panier, dans une seule transaction.
    // Renvoie l'identifiant de la commande créée.
    public function creer(int $utilisateurId, string $adresse, string $telephone, array $lignes): int
    {
        $total = 0;
        foreach ($lignes as $l) {
            $total += $l['prix'] * $l['quantite'];
        }

        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO commandes (utilisateur_id, adresse_livraison, telephone, total)
                 VALUES (:uid, :adresse, :tel, :total)'
            );
            $stmt->execute([
                ':uid'     => $utilisateurId,
                ':adresse' => $adresse,
                ':tel'     => $telephone,
                ':total'   => $total,
            ]);
            $commandeId = (int) $this->db->lastInsertId();

            $ligne = $this->db->prepare(
                'INSERT INTO commande_lignes (commande_id, produit_id, taille, quantite, prix_unitaire)
                 VALUES (:cid, :pid, :taille, :qte, :prix)'
            );
            foreach ($lignes as $l) {
                $ligne->execute([
                    ':cid'   => $commandeId,
                    ':pid'   => $l['produit_id'],
                    ':taille' => $l['taille'],
                    ':qte'   => $l['quantite'],
                    ':prix'  => $l['prix'],
                ]);
            }

            // Décrémente le stock de chaque taille commandée
            $stock = $this->db->prepare(
                'UPDATE tailles_stock SET quantite = quantite - :qte
                 WHERE produit_id = :pid AND taille = :taille'
            );
            foreach ($lignes as $l) {
                $stock->execute([
                    ':qte'    => $l['quantite'],
                    ':pid'    => $l['produit_id'],
                    ':taille' => $l['taille'],
                ]);
            }

            // Vide le panier de cet utilisateur
            $this->db->prepare('DELETE FROM panier WHERE utilisateur_id = :uid')
                     ->execute([':uid' => $utilisateurId]);

            $this->db->commit();
            return $commandeId;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // Commandes d'un client, les plus récentes d'abord
    public function parUtilisateur(int $utilisateurId): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, date_commande, total, statut
             FROM commandes WHERE utilisateur_id = :uid ORDER BY date_commande DESC, id DESC'
        );
        $stmt->execute([':uid' => $utilisateurId]);
        return $stmt->fetchAll();
    }

    // Une commande, uniquement si elle appartient à cet utilisateur
    public function parId(int $commandeId, int $utilisateurId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM commandes WHERE id = :id AND utilisateur_id = :uid'
        );
        $stmt->execute([':id' => $commandeId, ':uid' => $utilisateurId]);
        $commande = $stmt->fetch();
        return $commande ?: null;
    }
        // Les articles d'une commande
    public function lignes(int $commandeId): array
    {
        $stmt = $this->db->prepare(
            'SELECT cl.produit_id, cl.taille, cl.quantite, cl.prix_unitaire, p.nom
             FROM commande_lignes cl
             JOIN produits p ON p.id = cl.produit_id
             WHERE cl.commande_id = :id'
        );
        $stmt->execute([':id' => $commandeId]);
        return $stmt->fetchAll();
    }
}