<?php

class Account extends Model {
    public function getAccountsByUserId($userId) {
        $this->db->query('SELECT * FROM accounts WHERE user_id = :user_id AND archived = 0');
        $this->db->bind(':user_id', $userId);
        return $this->resultSet();
    }

    public function createAccount($data) {
        $this->db->query('INSERT INTO accounts (user_id, name, initial_balance, current_balance, type, color) VALUES (:user_id, :name, :initial_balance, :current_balance, :type, :color)');
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':initial_balance', $data['initial_balance']);
        $this->db->bind(':current_balance', $data['initial_balance']); // Initial is current at start
        $this->db->bind(':type', $data['type']);
        $this->db->bind(':color', $data['color']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function getAccountById($id) {
        $this->db->query('SELECT * FROM accounts WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->single();
    }

    public function updateBalance($id, $newBalance) {
        $this->db->query('UPDATE accounts SET current_balance = :balance WHERE id = :id');
        $this->db->bind(':balance', $newBalance);
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
