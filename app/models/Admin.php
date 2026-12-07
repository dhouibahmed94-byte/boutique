<?php
class Admin extends Model
{
    // Statuts possibles d'une commande
    public const STATUTS = ['en_attente', 'confirmee', 'expediee', 'livree', 'annulee'];

    // Chiffres du tableau de bord
    public function statistiques(): array
    {
        $nbCommandes = (int) $this->db->query('SELECT COUNT(*) FROM commandes')->fetchColumn();
        $enAttente   = (int) $this->db->query("SELECT COUNT(*) FROM commandes WHERE statut = 'en_attente'")->fetchColumn();
        $nbClients   = (int) $this->db->query("SELECT COUNT(*) FROM utilisateurs WHERE role = 'client'")->fetchColumn();
        $chiffre     = (float) $this->db->query("SELECT COALESCE(SUM(total), 0) FROM commandes WHERE statut <> 'annulee'")->fetchColumn();

        // Tailles dont il reste 3 pièces ou moins
        $stockFaible = $this->db->query(
            'SELECT p.nom, ts.taille, ts.quantite
             FROM tailles_stock ts
             JOIN produits p ON p.id = ts.produit_id
             WHERE ts.quantite <= 3
             ORDER BY ts.quantite, p.nom'
        )->fetchAll();

        return [
            'nb_commandes' => $nbCommandes,
            'en_attente'   => $enAttente,
            'nb_clients'   => $nbClients,
            'chiffre'      => $chiffre,
            'stock_faible' => $stockFaible,
        ];
    }

    // Toutes les commandes, ou seulement celles d'un statut
    public function commandes(?string $statut = null): array
    {
        $sql = 'SELECT c.id, c.date_commande, c.total, c.statut, c.telephone,
                       u.nom AS client_nom
                FROM commandes c
                JOIN utilisateurs u ON u.id = c.utilisateur_id';
        $params = [];

        if ($statut !== null) {
            $sql .= ' WHERE c.statut = :statut';
            $params[':statut'] = $statut;
        }

        $sql .= ' ORDER BY c.date_commande DESC, c.id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // Une commande avec les coordonnées du client
    public function commande(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT c.*, u.nom AS client_nom, u.email AS client_email
             FROM commandes c
             JOIN utilisateurs u ON u.id = c.utilisateur_id
             WHERE c.id = :id'
        );
        $stmt->execute([':id' => $id]);
        $commande = $stmt->fetch();
        return $commande ?: null;
    }

    // Les articles d'une commande
    public function lignesCommande(int $id): array
    {
        $stmt = $this->db->prepare(
            'SELECT cl.taille, cl.quantite, cl.prix_unitaire, cl.produit_id, p.nom
             FROM commande_lignes cl
             JOIN produits p ON p.id = cl.produit_id
             WHERE cl.commande_id = :id'
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll();
    }

    // Change le statut. Si la commande est annulée, le stock est rendu ;
    // si elle est remise en cours après annulation, le stock est repris.
    public function changerStatut(int $id, string $nouveau): bool
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('SELECT statut FROM commandes WHERE id = :id FOR UPDATE');
            $stmt->execute([':id' => $id]);
            $actuel = $stmt->fetchColumn();

            if ($actuel === false) {
                $this->db->rollBack();
                return false;
            }

            if ($actuel !== $nouveau) {
                $this->db->prepare('UPDATE commandes SET statut = :statut WHERE id = :id')
                         ->execute([':statut' => $nouveau, ':id' => $id]);

                if ($nouveau === 'annulee' && $actuel !== 'annulee') {
                    $this->ajusterStock($id, 1);
                } elseif ($actuel === 'annulee' && $nouveau !== 'annulee') {
                    $this->ajusterStock($id, -1);
                }
            }

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // Ajoute (+1) ou retire (-1) les quantités de la commande au stock
    private function ajusterStock(int $commandeId, int $sens): void
    {
        $stmt = $this->db->prepare(
            'UPDATE tailles_stock SET quantite = quantite + :delta
             WHERE produit_id = :pid AND taille = :taille'
        );

        foreach ($this->lignesCommande($commandeId) as $l) {
            $stmt->execute([
                ':delta'  => $sens * (int) $l['quantite'],
                ':pid'    => $l['produit_id'],
                ':taille' => $l['taille'],
            ]);
        }
    }
}