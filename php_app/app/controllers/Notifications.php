<?php
class Notifications extends Controller {
    private $notificationModel;

    public function __construct() {
        $this->requireLogin();
        $this->notificationModel = $this->model('Notification');
    }

    public function index() {
        $userId = $_SESSION['user_id'];
        $notifications = $this->notificationModel->getUnread($userId);

        $data = [
            'notifications' => $notifications
        ];

        $this->view('notifications/index', $data);
    }

    public function mark_read($id) {
        if($this->notificationModel->markAsRead($id, $_SESSION['user_id'])) {
            $this->redirect('/notifications');
        }
    }
}
