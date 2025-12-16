<?php

class Transaction extends Model {
    public function getRecentTransactions($userId, $limit = 5) {
        $this->db->query('
            SELECT t.*, c.name as category_name, c.icon as category_icon, c.color as category_color, a.name as account_name
            FROM transactions t
            LEFT JOIN categories c ON t.category_id = c.id
            LEFT JOIN accounts a ON t.account_id = a.id
            WHERE t.user_id = :user_id
            ORDER BY t.date DESC
            LIMIT :limit
        ');
        $this->db->bind(':user_id', $userId);
        $this->db->bind(':limit', $limit);
        return $this->resultSet();
    }

    public function getMonthSummary($userId, $month, $year) {
        $this->db->query('
            SELECT type, SUM(amount) as total
            FROM transactions
            WHERE user_id = :user_id
            AND MONTH(date) = :month AND YEAR(date) = :year
            GROUP BY type
        ');
        $this->db->bind(':user_id', $userId);
        $this->db->bind(':month', $month);
        $this->db->bind(':year', $year);
        return $this->resultSet();
    }

    public function addTransaction($data) {
        $this->db->query('INSERT INTO transactions (user_id, account_id, category_id, type, description, amount, date, paid, observation) VALUES (:user_id, :account_id, :category_id, :type, :description, :amount, :date, :paid, :observation)');
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':account_id', $data['account_id']);
        $this->db->bind(':category_id', $data['category_id']);
        $this->db->bind(':type', $data['type']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':amount', $data['amount']);
        $this->db->bind(':date', $data['date']);
        $this->db->bind(':paid', $data['paid']);
        $this->db->bind(':observation', $data['observation']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }
}
