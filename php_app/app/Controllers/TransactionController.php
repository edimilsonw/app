<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Transaction;
use App\Models\Category;

class TransactionController extends Controller {
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
        $coupleId = $_SESSION['couple_id'] ?? null;
        if (!$coupleId) {
             $this->redirect('/couple');
        }

        $filters = [
            'month' => $_GET['month'] ?? date('Y-m'),
            'type' => $_GET['type'] ?? '',
            'category_id' => $_GET['category_id'] ?? ''
        ];

        $transactionModel = new Transaction();
        $transactions = $transactionModel->getAll($coupleId, $filters);
        $summary = $transactionModel->getSummary($coupleId, $filters['month']);

        $categoryModel = new Category();
        $categories = $categoryModel->getAll($coupleId);

        $this->view('transactions/index', [
            'transactions' => $transactions,
            'summary' => $summary,
            'filters' => $filters,
            'categories' => $categories
        ]);
    }

    public function create() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
        $coupleId = $_SESSION['couple_id'] ?? null;

        $categoryModel = new Category();
        $categories = $categoryModel->getAll($coupleId);

        $this->view('transactions/create', ['categories' => $categories]);
    }

    public function store() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
        \App\Core\CSRF::verify($_POST['csrf_token'] ?? '');

        $coupleId = $_SESSION['couple_id'] ?? null;

        $data = [
            'user_id' => $_SESSION['user_id'],
            'couple_id' => $coupleId,
            'type' => $_POST['type'],
            'amount' => $_POST['amount'],
            'date' => $_POST['date'],
            'category_id' => $_POST['category_id'],
            'description' => $_POST['description'],
            'origin_account' => $_POST['origin_account'],
            'is_recurring' => isset($_POST['is_recurring'])
        ];

        $transactionModel = new Transaction();
        $transactionModel->create($data);

        $this->redirect('/transactions');
    }

    public function delete() {
         if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
             $this->redirect('/transactions');
        }
        \App\Core\CSRF::verify($_POST['csrf_token'] ?? '');

        $coupleId = $_SESSION['couple_id'] ?? null;
        $id = $_POST['id'] ?? null;

        if ($coupleId && $id) {
            $transactionModel = new Transaction();
            $transactionModel->delete($id, $coupleId);
        }
        $this->redirect('/transactions');
    }
}
