<?php

class Category extends Model {
    public function getCategories($userId, $type) {
        // Fetch default categories (user_id IS NULL) and user specific categories
        $this->db->query('SELECT * FROM categories WHERE (user_id = :user_id OR user_id IS NULL) AND type = :type ORDER BY name ASC');
        $this->db->bind(':user_id', $userId);
        $this->db->bind(':type', $type);
        return $this->resultSet();
    }

    public function getAllCategories($userId) {
        $this->db->query('SELECT * FROM categories WHERE user_id = :user_id OR user_id IS NULL ORDER BY name ASC');
        $this->db->bind(':user_id', $userId);
        return $this->resultSet();
    }
}
