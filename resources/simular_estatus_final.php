<?php
// simular_estatus_final.php
require '../backend/conexion.php';

echo "Iniciando la simulación de calificaciones y estatus final...<br>";

// Obtiene todos los alumnos de la colección
$alumnos = $coleccion->find([]);

$alumnos_actualizados = 0;
foreach ($alumnos as $alumno) {
    // Genera un estatus final aleatorio para el alumno
    $estatus_final_simulado = (rand(1, 10) > 2) ? 'Aprobado' : 'Reprobado';
    
    // Actualiza el documento del alumno con el estatus final simulado
    $coleccion->updateOne(
        ['curp' => $alumno['curp']],
        ['$set' => ['estatus_fin' => $estatus_final_simulado]]
    );
    $alumnos_actualizados++;
}

echo "Proceso de simulación completado. Se actualizó el estatus final de $alumnos_actualizados alumnos.<br>";