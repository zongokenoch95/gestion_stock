<?php

require_once 'core/Model.php';

class UserModel extends Model {

    protected $table = 'utilisateur';

    // Trouver un utilisateur par email
    public function findByEmail($email) {
        $stmt = $this->db->prepare(
            "SELECT * FROM utilisateur WHERE email = ?"
        );
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    // Créer un utilisateur
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO utilisateur 
                (nom, prenom, email, mot_de_passe, role)
            VALUES 
                (:nom, :prenom, :email, :mot_de_passe, :role)
        ");
        return $stmt->execute([
            ':nom'          => $data['nom'],
            ':prenom'       => $data['prenom'] ?? null,
            ':email'        => $data['email'],
            ':mot_de_passe' => password_hash($data['mot_de_passe'], PASSWORD_BCRYPT),
            ':role'         => $data['role'] ?? 'vendeur'
        ]);
    }

    // Vérifier le mot de passe
    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
}