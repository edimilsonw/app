<?php
class Transaction extends Model {
    public function getTransactions($userId, $partnerId = null, $filters = []) {
        $sql = 'SELECT t.*, c.name as category_name, u.name as user_name
                FROM transactions t
                JOIN categories c ON t.category_id = c.id
                JOIN users u ON t.user_id = u.id
                WHERE (t.user_id = :user_id';

        if ($partnerId) {
            $sql .= ' OR t.user_id = :partner_id';
        }
        $sql .= ')';

        // Filters
        if (!empty($filters['month']) && !empty($filters['year'])) {
            $sql .= ' AND MONTH(t.date) = :month AND YEAR(t.date) = :year';
        }
        if (!empty($filters['category_id'])) {
            $sql .= ' AND t.category_id = :category_id';
        }

        $sql .= ' ORDER BY t.date DESC, t.created_at DESC';

        $this->db->query($sql);
        $this->db->bind(':user_id', $userId);
        if ($partnerId) {
            $this->db->bind(':partner_id', $partnerId);
        }

        if (!empty($filters['month']) && !empty($filters['year'])) {
            $this->db->bind(':month', $filters['month']);
            $this->db->bind(':year', $filters['year']);
        }
        if (!empty($filters['category_id'])) {
            $this->db->bind(':category_id', $filters['category_id']);
        }

        return $this->db->resultSet();
    }

    public function addTransaction($data) {
        $this->db->query('INSERT INTO transactions (user_id, category_id, type, amount, date, description, is_recurring)
                          VALUES (:user_id, :category_id, :type, :amount, :date, :description, :is_recurring)');
        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':category_id', $data['category_id']);
        $this->db->bind(':type', $data['type']);
        $this->db->bind(':amount', $data['amount']);
        $this->db->bind(':date', $data['date']);
        $this->db->bind(':description', $data['description']);
        $this->db->bind(':is_recurring', $data['is_recurring']);

        return $this->db->execute();
    }

    public function deleteTransaction($id, $userId, $partnerId = null) {
        // Can delete own or partner's transactions? Let's say yes for shared control.
        $sql = 'DELETE FROM transactions WHERE id = :id AND (user_id = :user_id';
        if ($partnerId) {
            $sql .= ' OR user_id = :partner_id';
        }
        $sql .= ')';

        $this->db->query($sql);
        $this->db->bind(':id', $id);
        $this->db->bind(':user_id', $userId);
        if ($partnerId) {
            $this->db->bind(':partner_id', $partnerId);
        }

        return $this->db->execute();
    }

    public function getMonthlyStats($month, $year, $userId, $partnerId = null) {
        $sql = 'SELECT type, SUM(amount) as total
                FROM transactions
                WHERE (user_id = :user_id';
        if ($partnerId) {
            $sql .= ' OR user_id = :partner_id';
        }
        $sql .= ') AND MONTH(date) = :month AND YEAR(date) = :year GROUP BY type';

        $this->db->query($sql);
        $this->db->bind(':user_id', $userId);
        if ($partnerId) {
            $this->db->bind(':partner_id', $partnerId);
        }
        $this->db->bind(':month', $month);
        $this->db->bind(':year', $year);

        return $this->db->resultSet();
    }

    public function checkRecurring($userId) {
        // Simple logic: Find recurring transactions from LAST month that don't exist in THIS month.
        // This is a simplified simulation. A real cron job is better, but pure PHP app usually does this on login.

        $lastMonth = date('m', strtotime('-1 month'));
        $lastMonthYear = date('Y', strtotime('-1 month'));

        $thisMonth = date('m');
        $thisMonthYear = date('Y');

        // Find recurring from last month
        $sql = "SELECT * FROM transactions
                WHERE is_recurring = 1
                AND MONTH(date) = :last_month
                AND YEAR(date) = :last_year
                AND user_id = :user_id";

        $this->db->query($sql);
        $this->db->bind(':last_month', $lastMonth);
        $this->db->bind(':last_year', $lastMonthYear);
        $this->db->bind(':user_id', $userId);

        $recurring = $this->db->resultSet();

        $generatedCount = 0;

        foreach($recurring as $t) {
            // Check if already exists in this month (simple check by description and amount to avoid dups)
            // Ideally we should have a parent_id but we kept schema simple.
            $checkSql = "SELECT id FROM transactions
                         WHERE user_id = :user_id
                         AND category_id = :category_id
                         AND amount = :amount
                         AND description = :description
                         AND MONTH(date) = :this_month
                         AND YEAR(date) = :this_year";

            $this->db->query($checkSql);
            $this->db->bind(':user_id', $userId);
            $this->db->bind(':category_id', $t->category_id);
            $this->db->bind(':amount', $t->amount);
            $this->db->bind(':description', $t->description);
            $this->db->bind(':this_month', $thisMonth);
            $this->db->bind(':this_year', $thisMonthYear);

            if($this->db->rowCount() == 0) {
                // Copy to this month
                $newDate = date('Y-m-d', mktime(0, 0, 0, $thisMonth, date('d', strtotime($t->date)), $thisMonthYear));

                $copyData = [
                    'user_id' => $userId,
                    'category_id' => $t->category_id,
                    'type' => $t->type,
                    'amount' => $t->amount,
                    'date' => $newDate,
                    'description' => $t->description,
                    'is_recurring' => 1
                ];
                $this->addTransaction($copyData);
                $generatedCount++;
            }
        }

        if($generatedCount > 0) {
            return "$generatedCount transações recorrentes geradas.";
        }
        return false;
    }

    public function getExpensesByCategory($month, $year, $userId, $partnerId = null) {
        $sql = 'SELECT t.category_id, c.name as category_name, SUM(t.amount) as total
                FROM transactions t
                JOIN categories c ON t.category_id = c.id
                WHERE t.type = \'expense\' AND (t.user_id = :user_id';
        if ($partnerId) {
            $sql .= ' OR t.user_id = :partner_id';
        }
        $sql .= ') AND MONTH(t.date) = :month AND YEAR(t.date) = :year
                GROUP BY t.category_id, c.name';

        $this->db->query($sql);
        $this->db->bind(':user_id', $userId);
        if ($partnerId) {
            $this->db->bind(':partner_id', $partnerId);
        }
        $this->db->bind(':month', $month);
        $this->db->bind(':year', $year);

        return $this->db->resultSet();
    }

    public function getBalanceHistory($userId, $partnerId = null) {
        // Last 6 months
        $sql = "SELECT
                    DATE_FORMAT(date, '%Y-%m') as month_year,
                    type,
                    SUM(amount) as total
                FROM transactions
                WHERE (user_id = :user_id";
        if($partnerId) {
             $sql .= " OR user_id = :partner_id";
        }
        $sql .= ") AND date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                 GROUP BY month_year, type
                 ORDER BY month_year ASC";

        $this->db->query($sql);
        $this->db->bind(':user_id', $userId);
        if ($partnerId) {
            $this->db->bind(':partner_id', $partnerId);
        }

        return $this->db->resultSet();
    }
}
