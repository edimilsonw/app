<?php

class DashboardController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('auth/login');
        }
        $this->accountModel = $this->model('Account');
        $this->transactionModel = $this->model('Transaction');
    }

    public function index() {
        $userId = $_SESSION['user_id'];

        $accounts = $this->accountModel->getAccountsByUserId($userId);

        // Calculate Total Balance
        $totalBalance = 0;
        foreach ($accounts as $account) {
            if ($account->include_in_total) {
                $totalBalance += $account->current_balance;
            }
        }

        // Get Month Summary
        $month = date('m');
        $year = date('Y');
        $summary = $this->transactionModel->getMonthSummary($userId, $month, $year);

        $income = 0;
        $expense = 0;
        foreach ($summary as $item) {
            if ($item->type == 'income') $income = $item->total;
            if ($item->type == 'expense') $expense = $item->total;
        }

        $recentTransactions = $this->transactionModel->getRecentTransactions($userId);

        $data = [
            'title' => 'Dashboard',
            'user_name' => $_SESSION['user_name'],
            'total_balance' => $totalBalance,
            'month_income' => $income,
            'month_expense' => $expense,
            'month_balance' => $income - $expense,
            'recent_transactions' => $recentTransactions,
            'accounts' => $accounts
        ];

        $this->view('dashboard/index', $data);
    }
}
