<?php
class Users extends Controller {
    private $userModel;

    public function __construct() {
        $this->userModel = $this->model('User');
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            $data = [
                'name' => trim($_POST['name']),
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'confirm_password' => trim($_POST['confirm_password']),
                'name_err' => '',
                'email_err' => '',
                'password_err' => '',
                'confirm_password_err' => ''
            ];

            if (empty($data['email'])) $data['email_err'] = 'Por favor insira o email';
            if ($this->userModel->findUserByEmail($data['email'])) $data['email_err'] = 'Email já cadastrado';
            if (empty($data['name'])) $data['name_err'] = 'Por favor insira o nome';
            if (empty($data['password'])) $data['password_err'] = 'Por favor insira a senha';
            if (strlen($data['password']) < 6) $data['password_err'] = 'Senha deve ter pelo menos 6 caracteres';
            if ($data['password'] != $data['confirm_password']) $data['confirm_password_err'] = 'Senhas não conferem';

            if (empty($data['email_err']) && empty($data['name_err']) && empty($data['password_err']) && empty($data['confirm_password_err'])) {
                $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

                if ($this->userModel->register($data)) {
                    $this->redirect('/users/login');
                } else {
                    die('Algo deu errado');
                }
            } else {
                $this->view('users/register', $data);
            }
        } else {
            $data = [
                'name' => '',
                'email' => '',
                'password' => '',
                'confirm_password' => '',
                'name_err' => '',
                'email_err' => '',
                'password_err' => '',
                'confirm_password_err' => ''
            ];
            $this->view('users/register', $data);
        }
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            $data = [
                'email' => trim($_POST['email']),
                'password' => trim($_POST['password']),
                'email_err' => '',
                'password_err' => ''
            ];

            if (empty($data['email'])) $data['email_err'] = 'Insira o email';
            if (empty($data['password'])) $data['password_err'] = 'Insira a senha';

            if ($this->userModel->findUserByEmail($data['email'])) {
                // User found
            } else {
                $data['email_err'] = 'Usuário não encontrado';
            }

            if (empty($data['email_err']) && empty($data['password_err'])) {
                $loggedInUser = $this->userModel->login($data['email'], $data['password']);
                if ($loggedInUser) {
                    $this->createUserSession($loggedInUser);
                } else {
                    $data['password_err'] = 'Senha incorreta';
                    $this->view('users/login', $data);
                }
            } else {
                $this->view('users/login', $data);
            }
        } else {
            $data = [
                'email' => '',
                'password' => '',
                'email_err' => '',
                'password_err' => ''
            ];
            $this->view('users/login', $data);
        }
    }

    public function createUserSession($user) {
        $_SESSION['user_id'] = $user->id;
        $_SESSION['user_email'] = $user->email;
        $_SESSION['user_name'] = $user->name;
        $this->redirect('/dashboard');
    }

    public function logout() {
        unset($_SESSION['user_id']);
        unset($_SESSION['user_email']);
        unset($_SESSION['user_name']);
        session_destroy();
        $this->redirect('/users/login');
    }

    public function invite() {
        $this->requireLogin();

        $code = '';
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Generate Invite
            $code = $this->userModel->generateInviteCode($_SESSION['user_id']);
        } else {
            // Get existing invite code if any
             $user = $this->userModel->getUserById($_SESSION['user_id']);
             $code = $user->invite_code;
        }

        $this->view('users/invite', ['code' => $code]);
    }

    public function link() {
        $this->requireLogin();

        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $code = trim($_POST['code']);
            if($this->userModel->linkPartner($_SESSION['user_id'], $code)) {
                // Success
                $this->redirect('/dashboard');
            } else {
                $this->view('users/link', ['error' => 'Código inválido ou erro ao vincular.']);
            }
        } else {
            $this->view('users/link');
        }
    }
}
