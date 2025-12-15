<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Couple;
use App\Models\User;

class CoupleController extends Controller {
    public function index() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }

        $userModel = new User();
        $currentUser = $userModel->findById($_SESSION['user_id']);

        // Update session just in case
        $_SESSION['couple_id'] = $currentUser['couple_id'];

        if ($currentUser['couple_id']) {
            $coupleModel = new Couple();
            $code = $coupleModel->getCode($currentUser['couple_id']);
            $this->view('couple/index', ['code' => $code, 'is_linked' => true]);
        } else {
            $this->view('couple/index', ['is_linked' => false]);
        }
    }

    public function create() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
        \App\Core\CSRF::verify($_POST['csrf_token'] ?? '');

        $coupleModel = new Couple();
        $coupleId = $coupleModel->create();

        if ($coupleId) {
            $userModel = new User();
            $userModel->updateCoupleId($_SESSION['user_id'], $coupleId);
            $_SESSION['couple_id'] = $coupleId;
            $this->redirect('/couple');
        } else {
             $this->view('couple/index', ['error' => 'Failed to create couple link.', 'is_linked' => false]);
        }
    }

    public function join() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
        \App\Core\CSRF::verify($_POST['csrf_token'] ?? '');

        $code = $_POST['code'] ?? '';
        $coupleModel = new Couple();
        $couple = $coupleModel->findByCode($code);

        if ($couple) {
            $userModel = new User();
            $userModel->updateCoupleId($_SESSION['user_id'], $couple['id']);
            $_SESSION['couple_id'] = $couple['id'];
            $this->redirect('/dashboard');
        } else {
            $this->view('couple/index', ['error' => 'Invalid code.', 'is_linked' => false]);
        }
    }
}
