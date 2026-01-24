<?php

# Establece la conexión con la base de datos MySQL utilizando mysqli.
$host = "localhost";
$user = "root";
$pass = "";
$db   = "geret_antenas";

# Aqui crear conexión a la base de datos
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
