<?php
class User extends Model
{
    // Cherche un utilisateur par son email, ou renvoie null
    public function parEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM utilisateurs WHERE email = :email');
        $stmt->execute([':email' => $email]);
        $utilisateur = $stmt->fetch();
        return $utilisateur ?: null;
    }

    // Un utilisateur par son identifiant
    public function parId(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM utilisateurs WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $utilisateur = $stmt->fetch();
        return $utilisateur ?: null;
    }

    // Crée un client. Le mot de passe est enregistré tel quel (projet d'exercice).
    public function creer(string $nom, string $email, string $motDePasse, string $telephone, string $adresse): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO utilisateurs (nom, email, mot_de_passe, telephone, adresse, role)
             VALUES (:nom, :email, :mdp, :telephone, :adresse, \'client\')'
        );
        return $stmt->execute([
            ':nom'       => $nom,
            ':email'     => $email,
            ':mdp'       => $motDePasse,
            ':telephone' => $telephone,
            ':adresse'   => $adresse,
        ]);
    }
}