<?php

class TransactionsController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('auth/login');
        }
        $this->transactionModel = $this->model('Transaction');
        $this->accountModel = $this->model('Account');
        $this->categoryModel = $this->model('Category');
        $this->logModel = $this->model('Log');
    }

    public function index() {
        $userId = $_SESSION['user_id'];
        $transactions = $this->transactionModel->getRecentTransactions($userId, 50); // Get last 50 for now

        $data = [
            'title' => 'Transações',
            'transactions' => $transactions
        ];

        $this->view('transactions/index', $data);
    }

    public function add() {
        $userId = $_SESSION['user_id'];

        $data = [
            'title' => 'Nova Transação',
            'accounts' => $this->accountModel->getAccountsByUserId($userId),
            'categories_income' => $this->categoryModel->getCategories($userId, 'income'),
            'categories_expense' => $this->categoryModel->getCategories($userId, 'expense'),
            'type' => 'expense',
            'description' => '',
            'amount' => '',
            'date' => date('Y-m-d'),
            'account_id' => '',
            'category_id' => '',
            'observation' => '',
            'description_err' => '',
            'amount_err' => '',
            'account_err' => '',
            'category_err' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            $data['type'] = trim($_POST['type']);
            $data['description'] = trim($_POST['description']);
            $data['amount'] = trim($_POST['amount']);
            $data['date'] = trim($_POST['date']);
            $data['account_id'] = trim($_POST['account_id']);
            $data['category_id'] = trim($_POST['category_id']);
            $data['observation'] = trim($_POST['observation']);
            $data['user_id'] = $userId;
            $data['paid'] = isset($_POST['paid']) ? 1 : 0; // Assuming paid by default or checkbox

            // Validation
            if (empty($data['description'])) $data['description_err'] = 'Insira a descrição';
            if (empty($data['amount'])) $data['amount_err'] = 'Insira o valor';
            if (empty($data['account_id'])) $data['account_err'] = 'Selecione uma conta';
            if (empty($data['category_id'])) $data['category_err'] = 'Selecione uma categoria';

            if (empty($data['description_err']) && empty($data['amount_err']) && empty($data['account_err']) && empty($data['category_err'])) {
                if ($this->transactionModel->addTransaction($data)) {
                    // Update Account Balance
                    $currentAccount = $this->accountModel->getAccountById($data['account_id']);
                    if ($currentAccount) {
                        $newBalance = $currentAccount->current_balance;
                        if ($data['type'] == 'expense') {
                            $newBalance -= $data['amount'];
                        } elseif ($data['type'] == 'income') {
                            $newBalance += $data['amount'];
                        }
                        $this->accountModel->updateBalance($data['account_id'], $newBalance);
                    }

                    $this->logModel->add($userId, 'CREATE_TRANSACTION', "{$data['type']} of {$data['amount']} created", 'transactions');
                    $this->redirect('dashboard');
                } else {
                    die('Algo deu errado');
                }
            } else {
                $this->view('transactions/create', $data);
            }
        } else {
            $this->view('transactions/create', $data);
        }
    }
}
