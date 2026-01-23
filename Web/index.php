<?php
$title = 'Listado de Antenas';
require_once __DIR__ . '/pages/layouts/header.php';

require_once __DIR__ . '/app/models/AntenaModel.php';
$antenas = getAntenas();
?>
<h1>Listado de Antenas</h1>


<table id="tabla-antenas" class="table table-bordered table-hover mt-4">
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
        <?php foreach ($antenas as $a): ?>
        <tr data-id="<?= $a['id'] ?>">
            <td><?= $a['id'] ?></td>
            <td><?= $a['codigo_antena'] ?></td>
            <td><?= $a['ip'] ?></td>
            <td>
                <span class="badge <?= $a['estado'] === 'Activa' ? 'bg-success' : 'bg-secondary' ?>">
                    <?= $a['estado'] ?>
                </span>
            </td>
            <td>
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

<script src="assets/js/main.js"></script>

<?php require_once __DIR__ . '/pages/layouts/footer.php'; ?>