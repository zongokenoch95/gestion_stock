<?php

class Model {
    
    protected $db;
    protected $table;

    public function __construct() {
        $this->db = getDB();
    }

    // Récupérer tous les enregistrements
    public function findAll() {
        $stmt = $this->db->prepare("SELECT * FROM {$this->table}");
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Récupérer un enregistrement par son id
    public function findById($id) {
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE id = ?"
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    // Supprimer un enregistrement
    public function delete($id) {
        $stmt = $this->db->prepare(
            "DELETE FROM {$this->table} WHERE id = ?"
        );
        return $stmt->execute([$id]);
    }

    // Compter les enregistrements
    public function count() {
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) as total FROM {$this->table}"
        );
        $stmt->execute();
        return $stmt->fetch()['total'];
    }
}