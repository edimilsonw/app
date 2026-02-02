<?php
class Reports extends Controller {
    private $transactionModel;
    private $userModel;

    public function __construct() {
        $this->requireLogin();
        $this->transactionModel = $this->model('Transaction');
        $this->userModel = $this->model('User');
    }

    public function index() {
        $userId = $_SESSION['user_id'];
        $partner = $this->userModel->getPartner($userId);
        $partnerId = $partner ? $partner->id : null;

        $month = isset($_GET['month']) ? $_GET['month'] : date('m');
        $year = isset($_GET['year']) ? $_GET['year'] : date('Y');

        $stats = $this->transactionModel->getMonthlyStats($month, $year, $userId, $partnerId);
        $expensesByCategory = $this->transactionModel->getExpensesByCategory($month, $year, $userId, $partnerId);
        $balanceHistory = $this->transactionModel->getBalanceHistory($userId, $partnerId);

        // Prepare data for Pie Chart (Expenses)
        $chartLabels = [];
        $chartData = [];
        foreach($expensesByCategory as $cat) {
            $chartLabels[] = $cat->category_name;
            $chartData[] = $cat->total;
        }

        // Prepare data for Line Chart (Balance History)
        $lineLabels = [];
        $lineData = [];
        $tempData = [];

        // Process raw SQL data into structured array [month] => balance
        foreach($balanceHistory as $row) {
            if(!isset($tempData[$row->month_year])) {
                $tempData[$row->month_year] = 0;
            }
            if($row->type == 'income') {
                $tempData[$row->month_year] += $row->total;
            } else {
                $tempData[$row->month_year] -= $row->total;
            }
        }

        foreach($tempData as $m => $bal) {
            $lineLabels[] = date('M/Y', strtotime($m . '-01'));
            $lineData[] = $bal;
        }

        $data = [
            'stats' => $stats,
            'expenses_by_category' => $expensesByCategory,
            'chart_labels' => json_encode($chartLabels),
            'chart_data' => json_encode($chartData),
            'line_labels' => json_encode($lineLabels),
            'line_data' => json_encode($lineData),
            'month' => $month,
            'year' => $year
        ];

        $this->view('reports/index', $data);
    }
}
