<?php
class Category extends Model {
    public function getCategories($userId, $partnerId = null) {
        // Get global categories (user_id IS NULL) + user categories + partner categories
        $sql = 'SELECT * FROM categories WHERE user_id IS NULL OR user_id = :user_id';
        if($partnerId) {
            $sql .= ' OR user_id = :partner_id';
        }
        $sql .= ' ORDER BY type, name';

        $this->db->query($sql);
        $this->db->bind(':user_id', $userId);
        if($partnerId) {
            $this->db->bind(':partner_id', $partnerId);
        }

        return $this->db->resultSet();
    }

    public function addCategory($data) {
        $this->db->query('INSERT INTO categories (name, type, user_id) VALUES (:name, :type, :user_id)');
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':type', $data['type']);
        $this->db->bind(':user_id', $data['user_id']);

        return $this->db->execute();
    }

    public function deleteCategory($id, $userId) {
        // Only allow deleting own categories
        $this->db->query('DELETE FROM categories WHERE id = :id AND user_id = :user_id');
        $this->db->bind(':id', $id);
        $this->db->bind(':user_id', $userId);
        return $this->db->execute();
    }
}
