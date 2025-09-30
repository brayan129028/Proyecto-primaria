<?php
session_start();

if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . "/../backend/conexion.php";

$grupo_grado = $_POST['grupo_grado'] ?? '';
$maestro_asignado = $_POST['maestro'] ?? '';

if (!empty($grupo_grado) && !empty($maestro_asignado)) {
    $grado = substr($grupo_grado, 0, 1);
    $grupo = substr($grupo_grado, 1, 1);
    
    // Actualizar el campo 'maestro' para todos los alumnos en ese grado y grupo
    $updateResult = $coleccion->updateMany(
        ['grado' => $grado, 'grupo' => $grupo],
        ['$set' => ['maestro' => $maestro_asignado]]
    );

    $mensaje = urlencode("Maestro asignado con éxito. Alumnos actualizados: " . $updateResult->getModifiedCount());
    header("Location: asignar_maestro.php?mensaje=$mensaje&tipo=exito");
    exit;
} else {
    $mensaje = urlencode("Error: Debes seleccionar un grupo y un maestro.");
    header("Location: asignar_maestro.php?mensaje=$mensaje&tipo=error");
    exit;
}