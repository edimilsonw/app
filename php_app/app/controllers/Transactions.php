<?php
class Transactions extends Controller {
    private $transactionModel;
    private $categoryModel;
    private $userModel;

    public function __construct() {
        $this->requireLogin();
        $this->transactionModel = $this->model('Transaction');
        $this->categoryModel = $this->model('Category');
        $this->userModel = $this->model('User');
    }

    public function index() {
        $userId = $_SESSION['user_id'];
        $partner = $this->userModel->getPartner($userId);
        $partnerId = $partner ? $partner->id : null;

        $filters = [];
        if(isset($_GET['month']) && isset($_GET['year'])) {
            $filters['month'] = $_GET['month'];
            $filters['year'] = $_GET['year'];
        } else {
             $filters['month'] = date('m');
             $filters['year'] = date('Y');
        }

        if(isset($_GET['category_id']) && !empty($_GET['category_id'])) {
            $filters['category_id'] = $_GET['category_id'];
        }

        $transactions = $this->transactionModel->getTransactions($userId, $partnerId, $filters);
        $categories = $this->categoryModel->getCategories($userId, $partnerId);

        $data = [
            'transactions' => $transactions,
            'categories' => $categories,
            'filters' => $filters
        ];

        $this->view('transactions/index', $data);
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            $data = [
                'user_id' => $_SESSION['user_id'],
                'category_id' => trim($_POST['category_id']),
                'type' => trim($_POST['type']),
                'amount' => trim($_POST['amount']),
                'date' => trim($_POST['date']),
                'description' => trim($_POST['description']),
                'is_recurring' => isset($_POST['is_recurring']) ? 1 : 0
            ];

            if ($this->transactionModel->addTransaction($data)) {
                $this->redirect('/transactions');
            } else {
                die('Something went wrong');
            }
        } else {
             $userId = $_SESSION['user_id'];
             $partner = $this->userModel->getPartner($userId);
             $partnerId = $partner ? $partner->id : null;

             $categories = $this->categoryModel->getCategories($userId, $partnerId);

             $data = [
                 'categories' => $categories,
                 'type' => isset($_GET['type']) ? $_GET['type'] : 'expense'
             ];

             $this->view('transactions/add', $data);
        }
    }

    public function delete($id) {
         $userId = $_SESSION['user_id'];
         $partner = $this->userModel->getPartner($userId);
         $partnerId = $partner ? $partner->id : null;

         if($this->transactionModel->deleteTransaction($id, $userId, $partnerId)) {
             $this->redirect('/transactions');
         } else {
             die('Something went wrong');
         }
    }
}
