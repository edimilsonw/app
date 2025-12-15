<?php

namespace App\Models;

use App\Core\Model;

class Couple extends Model {
    public function create() {
        // Generate a random 6-char code
        $code = strtoupper(substr(md5(uniqid(rand(), true)), 0, 6));
        $stmt = $this->db->prepare("INSERT INTO couples (code) VALUES (?)");
        if ($stmt->execute([$code])) {
            return $this->db->lastInsertId();
        }
        return false;
    }

    public function findByCode($code) {
        $stmt = $this->db->prepare("SELECT * FROM couples WHERE code = ?");
        $stmt->execute([$code]);
        return $stmt->fetch();
    }

    public function getCode($id) {
         $stmt = $this->db->prepare("SELECT code FROM couples WHERE id = ?");
         $stmt->execute([$id]);
         return $stmt->fetchColumn();
    }
}
