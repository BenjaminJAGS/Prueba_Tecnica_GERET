<?php
$title = 'Listado de Antenas';
require_once __DIR__ . '/pages/layouts/header.php';

require_once __DIR__ . '/app/models/AntenaModel.php';
$antenas = getAntenas();
?>

<!-- Contenedor principal con fondo gris claro y bordes redondeados -->
<div class="container my-5">
    <div class="p-4 bg-light rounded shadow-sm">
        <h1 class="mb-4 text-left">Listado de Antenas</h1>

        <!-- Tabla de antenas -->
        <div class="table-responsive">
            <table id="tabla-antenas" class="table table-striped table-hover align-middle table-rounded">
                <thead class="table-dark table-rounded-top">
                    <tr>
                        <th>ID</th>
                        <th>Código</th>
                        <th>IP</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($antenas as $a): ?>
                    <tr data-id="<?= $a['id'] ?>">
                        <td><?= $a['id'] ?></td>
                        <td><?= $a['codigo_antena'] ?></td>
                        <td><?= $a['ip'] ?></td>
                        <td>
                            <!-- Badge que indica el estado de la antena -->
                            <span class="badge <?= $a['estado'] === 'Activa' ? 'bg-success' : 'bg-secondary' ?>">
                                <?= $a['estado'] ?>
                            </span>
                        </td>
                        <td>
                            <!-- Boton para cambiar el estado de la antena -->
                            <button class="btn btn-sm btn-estado <?= $a['estado'] === 'Activa' ? 'btn-danger' : 'btn-success' ?>"
                                    data-id="<?= $a['id'] ?>"
                                    data-estado="<?= $a['estado'] ?>">
                                <?= $a['estado'] === 'Activa' ? 'Desactivar' : 'Activar' ?>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Script que maneja la interacción de los botones -->
<script src="assets/js/main.js"></script>

<?php require_once __DIR__ . '/pages/layouts/footer.php'; ?>
