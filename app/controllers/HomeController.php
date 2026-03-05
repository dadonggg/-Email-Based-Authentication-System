<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

final class HomeController extends Controller
{
    public function indexAction(): void
    {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('auth/login');
        }

        $userModel = new User();
        $user = $userModel->findById((int)$_SESSION['user_id']);

        if (!$user) {
            unset($_SESSION['user_id']);
            $this->redirect('auth/login');
        }

        $this->view('home/home', ['user' => $user]);
    }

    public function logoutAction(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        $this->redirect('auth/login');
    }
}
