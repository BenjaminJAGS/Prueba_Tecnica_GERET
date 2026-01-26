<?php
$title = 'Listado de Antenas';
require_once __DIR__ . '/pages/layouts/header.php';
require_once __DIR__ . '/app/functions/antena_functions.php';
$antenas = getAntenas();
?>

<!-- Contenedor principal con fondo gris claro y bordes redondeados -->
<div class="container my-5">
    <div class="p-4 bg-light rounded shadow-sm">
        <h1 class="mb-4 text-left">Listado de Antenas</h1>

        <div class="row mb-3">
            <div class="col-md-3">
                <input type="text" id="filtro-id" class="form-control" placeholder="Filtrar por ID">
            </div>

            <div class="col-md-3">
                <input type="text" id="filtro-codigo" class="form-control" placeholder="Filtrar por código">
            </div>

            <div class="col-md-3">
                <input type="text" id="filtro-ip" class="form-control" placeholder="Filtrar por IP">
            </div>

            <div class="col-md-3">
                <select id="filtro-estado" class="form-select">
                    <option value="">Todos los estados</option>
                    <option value="Activa">Activa</option>
                    <option value="Inactiva">Inactiva</option>
                </select>
            </div>
        </div>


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
                        <!-- Botón para cambiar el estado de la antena -->
                        <form action="app/scripts/update_estado.php" method="POST" style="display:inline;"
                            onsubmit="return confirm('¿Seguro que deseas cambiar el estado de esta antena?');">
                            <input type="hidden" name="id" value="<?= $a['id'] ?>">
                            <input type="hidden" name="estado" value="<?= $a['estado'] === 'Activa' ? 'Inactiva' : 'Activa' ?>">

                            <button type="submit"
                                class="btn btn-sm btn-estado <?= $a['estado'] === 'Activa' ? 'btn-danger' : 'btn-success' ?>">
                                <?= $a['estado'] === 'Activa' ? 'Desactivar' : 'Activar' ?>
                            </button>
                        </form>


                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Script que maneja la interacción de los filtros -->
<script src="/Prueba_Tecnica_GERET/Web/assets/js/main.js"></script>
<script src="/Prueba_Tecnica_GERET/Web/assets/js/index.js"></script>

<?php require_once __DIR__ . '/pages/layouts/footer.php'; ?>
