<?php
class Budgets extends Controller {
    private $budgetModel;
    private $categoryModel;
    private $transactionModel;
    private $userModel;

    public function __construct() {
        $this->requireLogin();
        $this->budgetModel = $this->model('Budget');
        $this->categoryModel = $this->model('Category');
        $this->transactionModel = $this->model('Transaction');
        $this->userModel = $this->model('User');
    }

    public function index() {
        $userId = $_SESSION['user_id'];
        $partner = $this->userModel->getPartner($userId);
        $partnerId = $partner ? $partner->id : null;

        $month = isset($_GET['month']) ? $_GET['month'] : date('m');
        $year = isset($_GET['year']) ? $_GET['year'] : date('Y');

        // Get categories (Expenses only)
        $categories = $this->categoryModel->getCategories($userId, $partnerId);
        $expenseCategories = array_filter($categories, function($cat) {
            return $cat->type == 'expense';
        });

        // Get existing budgets
        $budgets = $this->budgetModel->getBudgets($month, $year, $userId, $partnerId);

        // Get actual spending
        $spending = $this->transactionModel->getExpensesByCategory($month, $year, $userId, $partnerId);

        // Merge data
        $budgetData = [];
        foreach($expenseCategories as $cat) {
            $limit = 0;
            $spent = 0;

            // Find limit
            foreach($budgets as $b) {
                if($b->category_id == $cat->id) {
                    $limit = $b->amount;
                    break;
                }
            }

            // Find spent
            foreach($spending as $s) {
                if($s->category_id == $cat->id) {
                    $spent = $s->total;
                    break;
                }
            }

            $percentage = ($limit > 0) ? ($spent / $limit) * 100 : 0;

            $budgetData[] = [
                'category_id' => $cat->id,
                'category_name' => $cat->name,
                'limit' => $limit,
                'spent' => $spent,
                'percentage' => $percentage
            ];
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
             // Save budget
             $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

             $data = [
                 'user_id' => $userId,
                 'category_id' => $_POST['category_id'],
                 'amount' => $_POST['amount'],
                 'month' => $month,
                 'year' => $year
             ];

             if($this->budgetModel->setBudget($data)) {
                 $this->redirect('/budgets?month='.$month.'&year='.$year);
             }
        }

        $data = [
            'budgets' => $budgetData,
            'month' => $month,
            'year' => $year
        ];

        $this->view('budgets/index', $data);
    }
}
