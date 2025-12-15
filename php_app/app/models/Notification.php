<?php
class Notification extends Model {
    public function getUnread($userId) {
        $this->db->query('SELECT * FROM notifications WHERE user_id = :user_id AND is_read = 0 ORDER BY created_at DESC');
        $this->db->bind(':user_id', $userId);
        return $this->db->resultSet();
    }

    public function create($userId, $message) {
        $this->db->query('INSERT INTO notifications (user_id, message) VALUES (:user_id, :message)');
        $this->db->bind(':user_id', $userId);
        $this->db->bind(':message', $message);
        return $this->db->execute();
    }

    public function markAsRead($id, $userId) {
        $this->db->query('UPDATE notifications SET is_read = 1 WHERE id = :id AND user_id = :user_id');
        $this->db->bind(':id', $id);
        $this->db->bind(':user_id', $userId);
        return $this->db->execute();
    }
}
