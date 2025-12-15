<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller {
    public function login() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/dashboard');
        }
        $this->view('auth/login');
    }

    public function authenticate() {
        \App\Core\CSRF::verify($_POST['csrf_token'] ?? '');
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true); // Prevent Session Fixation
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['couple_id'] = $user['couple_id'];

            // Trigger Recurring Transactions Check
            $transactionModel = new \App\Models\Transaction();
            if ($user['couple_id']) {
                $transactionModel->checkAndGenerateRecurring($user['couple_id']);
            }

            $this->redirect('/dashboard');
        } else {
            $this->view('auth/login', ['error' => 'Invalid credentials']);
        }
    }

    public function register() {
        $this->view('auth/register');
    }

    public function store() {
        \App\Core\CSRF::verify($_POST['csrf_token'] ?? '');
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        if ($userModel->findByEmail($email)) {
             $this->view('auth/register', ['error' => 'Email already exists']);
             return;
        }

        if ($userModel->create($name, $email, $password)) {
            $this->redirect('/login');
        } else {
            $this->view('auth/register', ['error' => 'Registration failed']);
        }
    }

    public function logout() {
        session_destroy();
        $this->redirect('/login');
    }
}
