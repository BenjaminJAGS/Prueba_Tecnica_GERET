<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: pages/login.php");
    exit;
}

require_once __DIR__ . '/app/models/db.php';
require_once __DIR__ . '/app/models/AntenaModel.php';

$antenas = getAntenas();?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Antenas</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Tu CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <span></span>
        <a href="pages/logout.php" class="btn btn-outline btn-sm">➜]Cerrar sesión</a>
    </div>
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <span>Bienvenido, <?= $_SESSION['user'] ?></span>

      
        </div>

        <h1>Listado de Antenas</h1>
        <table class="table table-bordered table-hover mt-4">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Código</th>
                    <th>IP</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($antenas as $a): ?>
                <tr>
                    <td><?= $a['id'] ?></td>
                    <td><?= $a['codigo_antena'] ?></td>
                    <td><?= $a['ip'] ?></td>
                    <td>
                        <?php if($a['estado'] == 'Activa'): ?>
                            <span class="badge bg-success">Activa</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">Inactiva</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($a['estado'] == 'Activa'): ?>
                            <a class="btn btn-sm btn-danger btn-estado"
                            href="app/scripts/update_estado.php?id=<?= $a['id'] ?>&estado=Inactiva">Desactivar</a>
                        <?php else: ?>
                            <a class="btn btn-sm btn-success btn-estado"
                            href="app/scripts/update_estado.php?id=<?= $a['id'] ?>&estado=Activa">Activar</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <script src="assets/js/main.js"></script>
    </div>    
</body>
</html>