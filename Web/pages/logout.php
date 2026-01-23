<?php
session_start();
session_unset();
session_destroy();

header("Location: /Prueba_Tecnica_GERET/Web/pages/login.php");
exit;
