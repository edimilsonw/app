<?php

namespace App\Models;

use App\Core\Model;

class Transaction extends Model {
    public function create($data) {
        $stmt = $this->db->prepare("
            INSERT INTO transactions
            (user_id, couple_id, category_id, type, amount, description, date, origin_account, is_recurring)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['user_id'],
            $data['couple_id'],
            $data['category_id'],
            $data['type'],
            $data['amount'],
            $data['description'],
            $data['date'],
            $data['origin_account'],
            $data['is_recurring'] ? 1 : 0
        ]);
    }

    public function getAll($coupleId, $filters = []) {
        $sql = "
            SELECT t.*, c.name as category_name, u.name as user_name
            FROM transactions t
            JOIN categories c ON t.category_id = c.id
            JOIN users u ON t.user_id = u.id
            WHERE t.couple_id = ?
        ";
        $params = [$coupleId];

        if (!empty($filters['month'])) {
            $sql .= " AND DATE_FORMAT(t.date, '%Y-%m') = ?";
            $params[] = $filters['month'];
        }

        if (!empty($filters['type'])) {
            $sql .= " AND t.type = ?";
            $params[] = $filters['type'];
        }

        if (!empty($filters['category_id'])) {
            $sql .= " AND t.category_id = ?";
            $params[] = $filters['category_id'];
        }

        $sql .= " ORDER BY t.date DESC, t.id DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getSummary($coupleId, $month) {
        // Total Income
        $stmt = $this->db->prepare("SELECT SUM(amount) FROM transactions WHERE couple_id = ? AND type = 'income' AND DATE_FORMAT(date, '%Y-%m') = ?");
        $stmt->execute([$coupleId, $month]);
        $income = $stmt->fetchColumn() ?: 0;

        // Total Expense
        $stmt = $this->db->prepare("SELECT SUM(amount) FROM transactions WHERE couple_id = ? AND type = 'expense' AND DATE_FORMAT(date, '%Y-%m') = ?");
        $stmt->execute([$coupleId, $month]);
        $expense = $stmt->fetchColumn() ?: 0;

        return ['income' => $income, 'expense' => $expense, 'balance' => $income - $expense];
    }

    public function getExpensesByCategory($coupleId, $month) {
        $stmt = $this->db->prepare("
            SELECT c.name, SUM(t.amount) as total
            FROM transactions t
            JOIN categories c ON t.category_id = c.id
            WHERE t.couple_id = ? AND t.type = 'expense' AND DATE_FORMAT(t.date, '%Y-%m') = ?
            GROUP BY c.id
        ");
        $stmt->execute([$coupleId, $month]);
        return $stmt->fetchAll();
    }

    public function getMonthlyBalances($coupleId) {
        $stmt = $this->db->prepare("
            SELECT DATE_FORMAT(date, '%Y-%m') as month,
                   SUM(CASE WHEN type = 'income' THEN amount ELSE -amount END) as net_amount
            FROM transactions
            WHERE couple_id = ?
            GROUP BY month
            ORDER BY month ASC
            LIMIT 12
        ");
        $stmt->execute([$coupleId]);
        return $stmt->fetchAll();
    }

    public function delete($id, $coupleId) {
        $stmt = $this->db->prepare("DELETE FROM transactions WHERE id = ? AND couple_id = ?");
        return $stmt->execute([$id, $coupleId]);
    }

    public function checkAndGenerateRecurring($coupleId) {
        // Find recurring transactions
        // For simplicity in MVP: We look for any recurring transaction.
        // If we find one, we check if a transaction with same description, amount, category exists in the CURRENT month.
        // If not, we clone it for the current month.
        // Real implementation would need a 'next_due_date' column.

        $stmt = $this->db->prepare("SELECT * FROM transactions WHERE couple_id = ? AND is_recurring = 1");
        $stmt->execute([$coupleId]);
        $recurringParams = $stmt->fetchAll();

        $currentMonth = date('Y-m');

        foreach ($recurringParams as $t) {
            // Check if it exists for this month
            // We assume "recurrence" means once a month on the same day-of-month.

            $day = date('d', strtotime($t['date']));
            $targetDate = date('Y-m-') . $day;

            // Don't generate future dates
            if ($targetDate > date('Y-m-d')) {
                continue;
            }

            $check = $this->db->prepare("
                SELECT id FROM transactions
                WHERE couple_id = ?
                AND description = ?
                AND amount = ?
                AND category_id = ?
                AND DATE_FORMAT(date, '%Y-%m') = ?
            ");
            $check->execute([$coupleId, $t['description'], $t['amount'], $t['category_id'], $currentMonth]);

            if (!$check->fetch()) {
                // Generate
                $newT = $t;
                $newT['date'] = $targetDate;
                unset($newT['id']);
                unset($newT['created_at']);
                $this->create($newT);
                error_log("Generated recurring transaction for couple $coupleId: {$t['description']}");
            }
        }
    }
}
