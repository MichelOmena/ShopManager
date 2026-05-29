<?php
    require_once '../Models/database.php';
    require_once '../includes/User.php';
    require_once '../includes/auth_class.php';
    require_once '../includes/logout.php';

    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', 1);
        ini_set('session.use_strict_mode', 1);
        ini_set('session.cookie_samesite', 'Lax');
        session_start();
    }

    $errors = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Handle logout if user is already logged in
        if (isset($_SESSION['email']) && !isset($_POST['email'])) {
            $logout = new Logout();
            $logout->logout();
            exit;
        }

        $csrfToken = $_POST['csrf_token'] ?? '';
        if (!Auth::verifyCsrfToken($csrfToken)) {
            $errors[] = 'Token de segurança inválido. Recarregue a página.';
        }

        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'O email é obrigatório e deve ser válido.';
        }
        if (empty($password)) {
            $errors[] = 'A senha é obrigatoria.';
        }

        if (empty($errors)) {
            $db = (new Database())->connect();
            $user = new User($db);
            $auth = new Auth($user);

            if ($auth->login($email, $password)) {
                header('Location: ../views/app_dashboard.php');
                exit;
            } else {
                $errors[] = 'Credenciais inválidas.';
            }
        }
    }
    ?>