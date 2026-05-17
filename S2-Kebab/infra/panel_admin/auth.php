<?php
session_start();

// Protección de rutas: redirige al login si no hay sesión activa
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
