<?php
require_once __DIR__ . '/../models/db.php';

# Obtiene todas las antenas de la base de datos.
function getAntenas() {
    global $conn;
    return $conn->query("SELECT * FROM antenas");
}

# Actualiza el estado de una antena específica.
function updateEstado($id, $estado) {
    global $conn;
    $stmt = $conn->prepare("UPDATE antenas SET estado=? WHERE id=?");
    $stmt->bind_param("si", $estado, $id);
    return $stmt->execute();
}
