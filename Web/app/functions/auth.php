<?php
require_once __DIR__ . '/../models/db.php';

# Función para validar el login de un usuario mediante username y password contra la base de datos.
function login($username, $password)
{
    global $conn;

    $stmt = $conn->prepare(
        "SELECT username FROM usuarios WHERE username = ? AND password = ?"
    );
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();

    return $stmt->get_result()->num_rows > 0;
}
