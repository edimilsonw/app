<?php
class User extends Model {
    public function register($data) {
        $this->db->query('INSERT INTO users (name, email, password) VALUES (:name, :email, :password)');
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', $data['password']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function login($email, $password) {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();
        if (!$row) return false;

        $hashed_password = $row->password;
        if (password_verify($password, $hashed_password)) {
            return $row;
        } else {
            return false;
        }
    }

    public function findUserByEmail($email) {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        if ($this->db->rowCount() > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function getUserById($id) {
        $this->db->query('SELECT * FROM users WHERE id = :id');
        $this->db->bind(':id', $id);

        return $this->db->single();
    }

    public function generateInviteCode($userId) {
        $code = bin2hex(random_bytes(5)); // Simple random code
        $this->db->query('UPDATE users SET invite_code = :code WHERE id = :id');
        $this->db->bind(':code', $code);
        $this->db->bind(':id', $userId);

        if($this->db->execute()){
            return $code;
        }
        return false;
    }

    public function linkPartner($userId, $inviteCode) {
        // Find user with this invite code
        $this->db->query('SELECT id FROM users WHERE invite_code = :code');
        $this->db->bind(':code', $inviteCode);
        $partner = $this->db->single();

        if(!$partner) return false;
        if($partner->id == $userId) return false; // Cannot link to self

        // Link both users
        $this->db->query('UPDATE users SET partner_id = :partner_id WHERE id = :id');
        $this->db->bind(':partner_id', $partner->id);
        $this->db->bind(':id', $userId);
        $this->db->execute();

        $this->db->query('UPDATE users SET partner_id = :partner_id WHERE id = :id');
        $this->db->bind(':partner_id', $userId);
        $this->db->bind(':id', $partner->id);
        $this->db->execute();

        return true;
    }

    public function getPartner($userId) {
        $this->db->query('SELECT partner_id FROM users WHERE id = :id');
        $this->db->bind(':id', $userId);
        $user = $this->db->single();

        if ($user && $user->partner_id) {
            return $this->getUserById($user->partner_id);
        }
        return false;
    }
}
