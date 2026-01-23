<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: ../../pages/login.php");
    exit;
}

require_once __DIR__ . '/../models/db.php';
require_once __DIR__ . '/../models/AntenaModel.php';

if(isset($_GET['id']) && isset($_GET['estado'])) {
    $id = intval($_GET['id']);
    $estado = $_GET['estado'];

    if(updateEstado($id, $estado)) {
        header("Location: ../../index.php"); // vuelve al listado
        exit;
    } else {
        echo "Error al actualizar el estado.";
    }
} else {
    echo "Faltan parámetros.";
}
