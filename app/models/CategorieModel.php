<?php

require_once 'core/Model.php';

class CategorieModel extends Model {

    protected $table = 'categorie';

    public function findAllWithParent() {
        $stmt = $this->db->prepare("
            SELECT c.*, p.nom as nom_parent
            FROM categorie c
            LEFT JOIN categorie p ON c.id_parent = p.id
            ORDER BY p.nom ASC, c.nom ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findPrincipales() {
        $stmt = $this->db->prepare("
            SELECT * FROM categorie
            WHERE id_parent IS NULL
            ORDER BY nom ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO categorie (nom, id_parent)
            VALUES (:nom, :id_parent)
        ");
        return $stmt->execute([
            ':nom'       => $data['nom'],
            ':id_parent' => $data['id_parent'] ?? null
        ]);
    }

    public function update($id, $data) {
        $stmt = $this->db->prepare("
            UPDATE categorie
            SET nom = :nom, id_parent = :id_parent
            WHERE id = :id
        ");
        return $stmt->execute([
            ':nom'       => $data['nom'],
            ':id_parent' => $data['id_parent'] ?? null,
            ':id'        => $id
        ]);
    }
}