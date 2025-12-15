<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Transaction;
use App\Models\Budget;
use App\Models\Category;

class DashboardController extends Controller {
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
        $coupleId = $_SESSION['couple_id'] ?? null;
        if (!$coupleId) {
             $this->redirect('/couple');
        }

        $month = date('Y-m');
        $transactionModel = new Transaction();
        $summary = $transactionModel->getSummary($coupleId, $month);
        $categoryExpenses = $transactionModel->getExpensesByCategory($coupleId, $month);
        $monthlyBalances = $transactionModel->getMonthlyBalances($coupleId);

        $budgetModel = new Budget();
        $budgets = $budgetModel->getForMonth($month, $coupleId);

        // Calculate Budget Progress
        $budgetProgress = [];
        foreach ($budgets as $b) {
            $spent = 0;
            foreach ($categoryExpenses as $ce) {
                if ($ce['name'] == $b['category_name']) {
                    $spent = $ce['total'];
                    break;
                }
            }
            $budgetProgress[] = [
                'name' => $b['category_name'],
                'limit' => $b['amount'],
                'spent' => $spent,
                'percent' => ($b['amount'] > 0) ? min(100, ($spent / $b['amount']) * 100) : 0,
                'status' => ($spent > $b['amount']) ? 'danger' : 'success'
            ];
        }

        // Check for Notification triggers (Mock)
        $this->checkNotifications($summary);

        $this->view('dashboard/index', [
            'summary' => $summary,
            'categoryExpenses' => $categoryExpenses,
            'monthlyBalances' => $monthlyBalances,
            'budgetProgress' => $budgetProgress
        ]);
    }

    private function checkNotifications($summary) {
        // Mock logic: If expense > 2000, log an alert
        if ($summary['expense'] > 2000) {
            error_log("Notification: High spending alert! Total expenses: " . $summary['expense']);
        }
    }
}
