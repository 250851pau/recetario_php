<?php
session_start();

// Inicializar el arreglo de favoritos en la sesión si no existe
if (!isset($_SESSION['favoritos'])) {
    $_SESSION['favoritos'] = [];
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    // Si ya estaba en favoritos, lo quitamos; si no, lo agregamos
    if (in_array($id, $_SESSION['favoritos'])) {
        $_SESSION['favoritos'] = array_diff($_SESSION['favoritos'], [$id]);
    } else {
        $_SESSION['favoritos'][] = $id;
    }
}

// Regresar exactamente a la página anterior (index.php o receta.php)
$volver = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
header("Location: $volver");
exit;