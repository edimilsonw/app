<?php
class Budget extends Model {
    public function getBudgets($month, $year, $userId, $partnerId = null) {
        $sql = 'SELECT b.*, c.name as category_name
                FROM budgets b
                JOIN categories c ON b.category_id = c.id
                WHERE b.month = :month AND b.year = :year AND (b.user_id = :user_id';
        if ($partnerId) {
            $sql .= ' OR b.user_id = :partner_id';
        }
        $sql .= ')';

        $this->db->query($sql);
        $this->db->bind(':month', $month);
        $this->db->bind(':year', $year);
        $this->db->bind(':user_id', $userId);
        if ($partnerId) {
            $this->db->bind(':partner_id', $partnerId);
        }
        return $this->db->resultSet();
    }

    public function setBudget($data) {
        // Check if exists
        $this->db->query('SELECT id FROM budgets WHERE user_id = :user_id AND category_id = :category_id AND month = :month AND year = :year');
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':category_id', $data['category_id']);
        $this->db->bind(':month', $data['month']);
        $this->db->bind(':year', $data['year']);

        $existing = $this->db->single();

        if ($existing) {
            $this->db->query('UPDATE budgets SET amount = :amount WHERE id = :id');
            $this->db->bind(':amount', $data['amount']);
            $this->db->bind(':id', $existing->id);
        } else {
            $this->db->query('INSERT INTO budgets (user_id, category_id, amount, month, year) VALUES (:user_id, :category_id, :amount, :month, :year)');
            $this->db->bind(':user_id', $data['user_id']);
            $this->db->bind(':category_id', $data['category_id']);
            $this->db->bind(':amount', $data['amount']);
            $this->db->bind(':month', $data['month']);
            $this->db->bind(':year', $data['year']);
        }
        return $this->db->execute();
    }
}
