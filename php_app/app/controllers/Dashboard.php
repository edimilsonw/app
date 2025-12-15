<?php
class Dashboard extends Controller {
    private $transactionModel;
    private $userModel;
    private $notificationModel;

    public function __construct() {
        $this->requireLogin();
        $this->transactionModel = $this->model('Transaction');
        $this->userModel = $this->model('User');
        $this->notificationModel = $this->model('Notification');
    }

    public function index() {
        $userId = $_SESSION['user_id'];

        // Check for recurring transactions and generate if needed
        $recurringMsg = $this->transactionModel->checkRecurring($userId);
        if($recurringMsg) {
            $this->notificationModel->create($userId, $recurringMsg);
        }
        $partner = $this->userModel->getPartner($userId);
        $partnerId = $partner ? $partner->id : null;

        $month = date('m');
        $year = date('Y');

        // Stats
        $stats = $this->transactionModel->getMonthlyStats($month, $year, $userId, $partnerId);

        $income = 0;
        $expense = 0;
        foreach($stats as $stat) {
            if($stat->type == 'income') $income = $stat->total;
            if($stat->type == 'expense') $expense = $stat->total;
        }
        $balance = $income - $expense;

        // Recent Transactions
        $transactions = $this->transactionModel->getTransactions($userId, $partnerId, ['month' => $month, 'year' => $year]);

        $data = [
            'income' => $income,
            'expense' => $expense,
            'balance' => $balance,
            'transactions' => array_slice($transactions, 0, 5), // Top 5
            'partner_name' => $partner ? $partner->name : null
        ];

        $this->view('dashboard/index', $data);
    }
}
