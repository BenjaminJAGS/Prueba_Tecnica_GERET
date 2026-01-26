<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../../pages/login.php");
    exit;
}

require_once __DIR__ . '/../models/db.php';
require_once __DIR__ . '/../functions/antena_functions.php';


$id     = $_POST['id']     ?? $_GET['id']     ?? null;
$estado = $_POST['estado'] ?? $_GET['estado'] ?? null;

if ($id && $estado) {
    $id = (int)$id;

    if (updateEstado($id, $estado)) {
        header("Location: ../../index.php?estado=ok");
        exit;
    } else {
        echo "Error al actualizar el estado.";
    }
} else {
    echo "Faltan parámetros.";
}
