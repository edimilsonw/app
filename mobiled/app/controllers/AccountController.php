<?php

class AccountController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('auth/login');
        }
        $this->accountModel = $this->model('Account');
        $this->logModel = $this->model('Log');
    }

    public function create() {
        $data = [
            'title' => 'Nova Conta',
            'name' => '',
            'initial_balance' => '',
            'type' => 'wallet',
            'color' => '#000000',
            'name_err' => '',
            'initial_balance_err' => ''
        ];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            $data['name'] = trim($_POST['name']);
            $data['initial_balance'] = trim($_POST['initial_balance']);
            $data['type'] = trim($_POST['type']);
            $data['color'] = trim($_POST['color']);
            $data['user_id'] = $_SESSION['user_id'];

            if (empty($data['name'])) {
                $data['name_err'] = 'Por favor insira o nome da conta';
            }

            if (empty($data['initial_balance'])) {
                $data['initial_balance'] = 0;
            }

            if (empty($data['name_err'])) {
                if ($this->accountModel->createAccount($data)) {
                    $this->logModel->add($_SESSION['user_id'], 'CREATE_ACCOUNT', "Account {$data['name']} created", 'accounts');
                    $this->redirect('dashboard');
                } else {
                    die('Algo deu errado');
                }
            } else {
                $this->view('accounts/create', $data);
            }
        } else {
            $this->view('accounts/create', $data);
        }
    }
}
