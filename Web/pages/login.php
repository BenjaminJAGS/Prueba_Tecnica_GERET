<?php
session_start();
require_once __DIR__ . '/../app/functions/auth.php';
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    # Llamar a la función login definida en auth.php
    if (login($_POST['username'], $_POST['password'])) {
        $_SESSION['user'] = $_POST['username'];
        header("Location: ../index.php");
        exit;
    } else {
        $error = "Usuario o contraseña incorrecta";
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

    <div class="card shadow" style="width: 350px;">
        <div class="card-body">
            <h4 class="text-center mb-4">Acceso al Sistema</h4>

            <?php if(isset($error)): ?>
                <div class="alert alert-danger text-center">
                    <?= $error ?>
                </div>
            <?php endif; ?>

            <form method="POST">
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
</body>
</html>
