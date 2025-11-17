<?php
require_once 'includes/functions.php';

// Cerrar sesión de forma segura
cerrarSesion();

// Redirigir al login con mensaje
header("Location: login.php");
exit();
?>
