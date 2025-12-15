<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Budget;
use App\Models\Category;

class BudgetController extends Controller {
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
        $coupleId = $_SESSION['couple_id'] ?? null;
        if (!$coupleId) {
             $this->redirect('/couple');
        }

        $monthYear = $_GET['month'] ?? date('Y-m');

        $budgetModel = new Budget();
        $budgets = $budgetModel->getForMonth($monthYear, $coupleId);

        $categoryModel = new Category();
        // Only expense categories usually have budgets
        $allCategories = $categoryModel->getAll($coupleId);
        $expenseCategories = array_filter($allCategories, function($c) { return $c['type'] === 'expense'; });

        $this->view('budgets/index', [
            'budgets' => $budgets,
            'categories' => $expenseCategories,
            'monthYear' => $monthYear
        ]);
    }

    public function store() {
        if (!isset($_SESSION['user_id'])) {
             $this->redirect('/login');
        }
        \App\Core\CSRF::verify($_POST['csrf_token'] ?? '');

        $coupleId = $_SESSION['couple_id'] ?? null;

        $categoryId = $_POST['category_id'] ?? null;
        $amount = $_POST['amount'] ?? 0;
        $monthYear = $_POST['month_year'] ?? date('Y-m');

        if ($coupleId && $categoryId) {
            $budgetModel = new Budget();
            $budgetModel->set($categoryId, $amount, $monthYear, $coupleId);
        }

        $this->redirect('/budgets?month=' . $monthYear);
    }
}
