<?php
include('../config/config.php');

session_unset();   // Limpia las variables de sesión
session_destroy(); // Destruye la sesión activa

redirigir('index.php');
?>
