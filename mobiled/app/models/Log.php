<?php

class Log extends Model {
    public function add($userId, $action, $description = null, $targetTable = null, $targetId = null) {
        $ip = $_SERVER['REMOTE_ADDR'] ?? null;
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? null;

        $this->db->query('INSERT INTO system_logs (user_id, action, description, target_table, target_id, ip_address, user_agent) VALUES (:user_id, :action, :description, :target_table, :target_id, :ip, :user_agent)');
        $this->db->bind(':user_id', $userId);
        $this->db->bind(':action', $action);
        $this->db->bind(':description', $description);
        $this->db->bind(':target_table', $targetTable);
        $this->db->bind(':target_id', $targetId);
        $this->db->bind(':ip', $ip);
        $this->db->bind(':user_agent', $userAgent);

        return $this->db->execute();
    }
}
