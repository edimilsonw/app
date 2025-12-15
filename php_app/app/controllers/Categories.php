<?php
class Categories extends Controller {
    private $categoryModel;
    private $userModel;

    public function __construct() {
        $this->requireLogin();
        $this->categoryModel = $this->model('Category');
        $this->userModel = $this->model('User');
    }

    public function index() {
        $userId = $_SESSION['user_id'];
        $partner = $this->userModel->getPartner($userId);
        $partnerId = $partner ? $partner->id : null;

        $categories = $this->categoryModel->getCategories($userId, $partnerId);

        $data = [
            'categories' => $categories
        ];

        $this->view('categories/index', $data);
    }

    public function add() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_SPECIAL_CHARS);

            $data = [
                'name' => trim($_POST['name']),
                'type' => trim($_POST['type']),
                'user_id' => $_SESSION['user_id']
            ];

            if ($this->categoryModel->addCategory($data)) {
                $this->redirect('/categories');
            } else {
                die('Something went wrong');
            }
        }
    }

    public function delete($id) {
        if($this->categoryModel->deleteCategory($id, $_SESSION['user_id'])) {
             $this->redirect('/categories');
         } else {
             // Likely tried to delete a global category or partner's category
             die('Cannot delete this category');
         }
    }
}
