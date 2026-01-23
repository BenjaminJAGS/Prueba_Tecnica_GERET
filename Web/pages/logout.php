<?php
session_start();
session_destroy(); // destruye la sesión
header("Location: login.php"); // redirige al login
exit;
