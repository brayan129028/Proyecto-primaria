<?php
require '../backend/conexion.php';

echo "Iniciando la corrección de datos de alumnos...<br>";

// Obtiene todos los alumnos de la colección
$alumnos = $coleccion->find([]);

$alumnos_actualizados = 0;
foreach ($alumnos as $alumno) {
    // Si el alumno no tiene el estatus de inicio, lo actualiza
    if (!isset($alumno['estatus_inicio'])) {
        $coleccion->updateOne(
            ['curp' => $alumno['curp']],
            ['$set' => [
                'estatus_inicio' => 'Nuevo Ingreso',
                'estatus_fin' => 'En Curso'
            ]]
        );
        $alumnos_actualizados++;
    }
}

echo "Proceso de corrección completado. Se actualizaron $alumnos_actualizados alumnos.<br>";
?>