<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Category;

class CategoryController extends Controller {
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
        $coupleId = $_SESSION['couple_id'] ?? null;
        if (!$coupleId) {
             $this->redirect('/couple');
        }

        $categoryModel = new Category();
        $categories = $categoryModel->getAll($coupleId);

        $this->view('categories/index', ['categories' => $categories]);
    }

    public function store() {
        if (!isset($_SESSION['user_id'])) {
             $this->redirect('/login');
        }
        \App\Core\CSRF::verify($_POST['csrf_token'] ?? '');

        $coupleId = $_SESSION['couple_id'] ?? null;

        $name = $_POST['name'] ?? '';
        $type = $_POST['type'] ?? 'expense';

        if ($coupleId && $name) {
             $categoryModel = new Category();
             $categoryModel->create($name, $type, $coupleId);
        }

        $this->redirect('/categories');
    }

    public function delete() {
        if (!isset($_SESSION['user_id'])) {
             $this->redirect('/login');
        }
        // Change to POST check for better security
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
             $this->redirect('/categories');
        }
        \App\Core\CSRF::verify($_POST['csrf_token'] ?? '');

        $coupleId = $_SESSION['couple_id'] ?? null;
        $id = $_POST['id'] ?? null;

        if ($coupleId && $id) {
            $categoryModel = new Category();
            // Check if used before delete? Or use soft delete.
            // For now, let's just delete, but we should switch to soft delete in next step.
            $categoryModel->delete($id, $coupleId);
        }
        $this->redirect('/categories');
    }
}
