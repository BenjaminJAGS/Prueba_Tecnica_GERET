<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: /Prueba_Tecnica_GERET/Web/pages/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'GERET' ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="/Prueba_Tecnica_GERET/Web/assets/css/style.css">

    <script src="/Prueba_Tecnica_GERET/Web/app/scripts/logout.js" defer></script>
</head>

<body>
<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-text text-white">
        GERET | Bienvenido <?= htmlspecialchars($_SESSION['user']) ?>
    </span>

    <a href="/Prueba_Tecnica_GERET/Web/pages/logout.php"
        class="btn btn-outline-light btn-sm">
        Cerrar sesión
    </a>

</nav>

<main class="container mt-4">
