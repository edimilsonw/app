<?php

class AuthController extends Controller {
    public function __construct() {
        $this->userModel = $this->model('User');
        $this->logModel = $this->model('Log');
    }

    public function index() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('dashboard');
        } else {
            $this->login();
        }
    }

    public function login() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('dashboard');
        }

        $data = [
            'title' => 'Login',
            'email' => '',
            'password' => '',
            'email_err' => '',
            'password_err' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            $data['email'] = trim($_POST['email']);
            $data['password'] = trim($_POST['password']);

            if (empty($data['email'])) {
                $data['email_err'] = 'Por favor, insira o email';
            }

            if (empty($data['password'])) {
                $data['password_err'] = 'Por favor, insira a senha';
            }

            if (empty($data['email_err']) && empty($data['password_err'])) {
                $loggedInUser = $this->userModel->login($data['email'], $data['password']);

                if ($loggedInUser) {
                    $this->logModel->add($loggedInUser->id, 'LOGIN', 'User logged in');
                    $this->createUserSession($loggedInUser);
                } else {
                    $data['password_err'] = 'Senha incorreta ou usuário não encontrado';
                    $this->view('auth/login', $data);
                }
            } else {
                $this->view('auth/login', $data);
            }
        } else {
            $this->view('auth/login', $data);
        }
    }

    public function register() {
        $data = [
            'title' => 'Criar Conta',
            'name' => '',
            'email' => '',
            'password' => '',
            'confirm_password' => '',
            'name_err' => '',
            'email_err' => '',
            'password_err' => '',
            'confirm_password_err' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            $data['name'] = trim($_POST['name']);
            $data['email'] = trim($_POST['email']);
            $data['password'] = trim($_POST['password']);
            $data['confirm_password'] = trim($_POST['confirm_password']);

            if (empty($data['name'])) $data['name_err'] = 'Por favor insira o nome';
            if (empty($data['email'])) $data['email_err'] = 'Por favor insira o email';
            else {
                if ($this->userModel->findUserByEmail($data['email'])) {
                    $data['email_err'] = 'Email já está em uso';
                }
            }
            if (empty($data['password'])) $data['password_err'] = 'Por favor insira a senha';
            elseif (strlen($data['password']) < 6) $data['password_err'] = 'Senha deve ter pelo menos 6 caracteres';
            if ($data['password'] != $data['confirm_password']) $data['confirm_password_err'] = 'Senhas não conferem';

            if (empty($data['name_err']) && empty($data['email_err']) && empty($data['password_err']) && empty($data['confirm_password_err'])) {
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

                if ($this->userModel->register($data)) {
                    // Log is tricky here because we don't have the ID yet unless we fetch it.
                    // For now, we skip log or we could fetch the user by email to get ID.
                    $newUser = $this->userModel->findUserByEmail($data['email']);
                    if ($newUser) {
                        $this->logModel->add($newUser->id, 'REGISTER', 'User registered');
                    }
                    $this->redirect('auth/login');
                } else {
                    die('Algo deu errado');
                }
            } else {
                $this->view('auth/register', $data);
            }
        } else {
            $this->view('auth/register', $data);
        }
    }

    public function createUserSession($user) {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_email'] = $user->email;
        $_SESSION['user_name'] = $user->name;
        $this->redirect('dashboard');
    }

    public function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_email']);
        unset($_SESSION['user_name']);
        session_destroy();
        $this->redirect('auth/login');
    }
}
