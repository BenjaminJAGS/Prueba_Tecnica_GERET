<?php
require_once 'db.php';

function getAntenas() {
    global $conn;
    return $conn->query("SELECT * FROM antenas");
}

function updateEstado($id, $estado) {
    global $conn;
    $stmt = $conn->prepare("UPDATE antenas SET estado=? WHERE id=?");
    $stmt->bind_param("si", $estado, $id);
    return $stmt->execute();
}
