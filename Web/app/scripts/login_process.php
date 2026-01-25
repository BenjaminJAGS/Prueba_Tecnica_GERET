<?php
session_start();
require_once __DIR__ . '/../functions/auth.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$success = login($username, $password);
if ($success) {
    $_SESSION['user'] = $username;
}

// Detecta si es petición AJAX (JS activado)
$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest';

if ($isAjax) {
    // Respuesta JSON solo para JS
    header('Content-Type: application/json');
    echo json_encode(['success' => $success]);
    exit; 
} else {
    // Redirección para formulario sin JS
    if ($success) {
        header('Location: ../../index.php'); // redirige al dashboard
        exit;
    } else {
        $_SESSION['error_msg'] = "Usuario o contraseña incorrecta";
        header('Location: ../../pages/login.php'); // vuelve al login
        exit;
    }
}
