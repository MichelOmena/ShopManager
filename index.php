<?php
require_once __DIR__ . '/includes/auth_class.php';
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.cookie_secure', 1);
    ini_set('session.use_strict_mode', 1);
    ini_set('session.cookie_samesite', 'Lax');
    session_start();
}
$csrfToken = Auth::generateCsrfToken();
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--CSS-->
    <link rel="stylesheet" href="./assets/styles/styles.css">
    <!-- Local Bootstrap CSS -->
    <link rel="stylesheet" href="./assets/styles/bootstrap.min.css">
    <title>Login</title>
</head>

<body class="login_body container d-flex justify-content-center align-items-center">
    <div class="login_box d-fluid justify-content-center align-items-center col-lg-4 p-5 rounded-5 mt-5 mb-3">
        <h1 class="text-center text-white">ONDISC</h1>
        <h2 class="text-center text-white mb-4">LOGIN</h2>
        <form action="./controllers/login_handler.php" method="POST" class="d-flex flex-column align-items-center justify-content-center">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken); ?>">
            <div class="d-flex justify-content-center mb-3">
                <input class="form-control-lg rounded-lg email" type="text" placeholder="E-mail" name="email">
            </div>
            <div class="d-flex justify-content-center mb-3">
                <input class="form-control-lg rounded-lg password" type="password" placeholder="Password" name="password">
            </div>
            <div class="d-flex justify-content-center">
                <input class="inputSubmit btn btn-primary btn-lg" type="submit" name="submit" value="enviar">
            </div>
        </form>
    </div>
    <!--Bootstrap Local-->
    <script src="./assets/javascript/bootstrap.bundle.min.js"></script>
    <!--JavaScript-->
    <script src="./assets/javascript/scripts.js"></script>
</body>

</html>