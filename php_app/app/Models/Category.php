<?php

namespace App\Models;

use App\Core\Model;

class Category extends Model {
    public function getAll($coupleId) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE (couple_id = ? OR couple_id IS NULL) AND deleted_at IS NULL ORDER BY name");
        $stmt->execute([$coupleId]);
        return $stmt->fetchAll();
    }

    public function create($name, $type, $coupleId) {
        $stmt = $this->db->prepare("INSERT INTO categories (name, type, couple_id) VALUES (?, ?, ?)");
        return $stmt->execute([$name, $type, $coupleId]);
    }

    public function delete($id, $coupleId) {
        // Soft delete: Only if it belongs to the couple (not global/null)
        $stmt = $this->db->prepare("UPDATE categories SET deleted_at = NOW() WHERE id = ? AND couple_id = ?");
        return $stmt->execute([$id, $coupleId]);
    }
}
