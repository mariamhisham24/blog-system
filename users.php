<?php
require __DIR__ . '/config/database.php';
require __DIR__ . '/models/User.php';

use app\models\User;

User::init($conn);

$action = $_GET['action'] ?? '';

switch ($action) {

    case 'create':
        ob_start();
        require __DIR__ . '/views/users/create.php';
        $content = ob_get_clean();
        break;

    case 'store':
        if (!empty($_POST)) {
            $data = [
                'name' => $_POST['name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'password' => $_POST['password'] ?? '123456',
                'is_admin' => $_POST['is_admin'] ?? 0
            ];
            User::create($data);
        }
        header("Location: ./users.php");
        exit;

    case 'edit':
        $userId = $_GET['user_id'] ?? 0;
        $user = User::getById($userId);
        ob_start();
        require __DIR__ . '/views/users/edit.php';
        $content = ob_get_clean();
        break;

    case 'update':
        if (!empty($_POST)) {
            $data = [
                'id' => $_POST['id'] ?? 0,
                'name' => $_POST['name'] ?? '',
                'email' => $_POST['email'] ?? '',
                'phone' => $_POST['phone'] ?? '',
                'is_admin' => $_POST['is_admin'] ?? 0
            ];
            User::update($data);
        }
        header("Location: ./users.php");
        exit;

    case 'delete':
        $userId = $_POST['user_id'] ?? 0;
        if ($userId) {
            User::delete($userId);
        }
        header("Location: ./users.php");
        exit;

    default:
        $users = User::all();
        ob_start();
        require __DIR__ . '/views/users/index.php';
        $content = ob_get_clean();
        break;
}

require __DIR__ . '/layouts/main.php';
