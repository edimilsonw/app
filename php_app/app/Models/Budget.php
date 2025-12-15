<?php

namespace App\Models;

use App\Core\Model;

class Budget extends Model {
    public function set($categoryId, $amount, $monthYear, $coupleId) {
        // Check if exists
        $stmt = $this->db->prepare("SELECT id FROM budgets WHERE category_id = ? AND month_year = ? AND couple_id = ?");
        $stmt->execute([$categoryId, $monthYear, $coupleId]);
        $exists = $stmt->fetch();

        if ($exists) {
            $stmt = $this->db->prepare("UPDATE budgets SET amount = ? WHERE id = ?");
            return $stmt->execute([$amount, $exists['id']]);
        } else {
            $stmt = $this->db->prepare("INSERT INTO budgets (category_id, amount, month_year, couple_id) VALUES (?, ?, ?, ?)");
            return $stmt->execute([$categoryId, $amount, $monthYear, $coupleId]);
        }
    }

    public function getForMonth($monthYear, $coupleId) {
        $stmt = $this->db->prepare("
            SELECT b.*, c.name as category_name
            FROM budgets b
            JOIN categories c ON b.category_id = c.id
            WHERE b.month_year = ? AND b.couple_id = ?
        ");
        $stmt->execute([$monthYear, $coupleId]);
        return $stmt->fetchAll();
    }
}
