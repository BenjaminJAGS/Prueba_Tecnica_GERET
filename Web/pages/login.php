<?php
session_start();
require_once __DIR__ . '/../app/functions/auth.php';

$error = null;

// Detectar si es AJAX
$isAjax = isset($_POST['ajax']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $success = login($_POST['username'], $_POST['password']);
    if ($success) {
        $_SESSION['user'] = $_POST['username'];
        
        if ($isAjax) {
            // Respuesta JSON para JS
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit;
        } else {
            // Submit normal → redirigir inmediatamente
            header("Location: ../index.php");
            exit;
        }
    } else {
        if ($isAjax) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false]);
            exit;
        } else {
            $error = "Usuario o contraseña incorrecta";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login | GERET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">

    <div class="card shadow login-container" id="login-container" style="width: 350px;">
        <div class="card-body">
            <h4 class="text-center mb-4">Acceso al Sistema</h4>

            <div id="error-msg" class="alert alert-danger text-center d-none"></div>

            <form id="login-form" method="POST" action="login.php">

                <div class="mb-3">
                    <label class="form-label">Usuario</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    Ingresar
                </button>
            </form>
        </div>
    </div>

    <script src="../assets/js/login.js"></script>
</body>
</html>
