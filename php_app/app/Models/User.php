<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class User extends Model {
    public function create($name, $email, $password) {
        $stmt = $this->db->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        return $stmt->execute([$name, $email, $hashedPassword]);
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        return $stmt->fetch();
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function updateCoupleId($userId, $coupleId) {
        $stmt = $this->db->prepare("UPDATE users SET couple_id = ? WHERE id = ?");
        return $stmt->execute([$coupleId, $userId]);
    }
}
