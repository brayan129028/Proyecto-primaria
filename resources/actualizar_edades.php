<?php
// Script para actualizar la edad de los alumnos existentes en MongoDB
require '../backend/conexion.php';

// Nueva función para calcular la edad con precisión a partir de la CURP
function calcularEdad($curp) {
    if (strlen($curp) < 10) {
        return null;
    }
    $anoNacimiento = (int) substr($curp, 4, 2);
    $mesNacimiento = (int) substr($curp, 6, 2);
    $diaNacimiento = (int) substr($curp, 8, 2);

    $anoActual = (int) date('y');
    $anoCompleto = ($anoNacimiento > $anoActual) ? 1900 + $anoNacimiento : 2000 + $anoNacimiento;

    $fechaNacimiento = new DateTime("$anoCompleto-$mesNacimiento-$diaNacimiento");
    $fechaActual = new DateTime();
    $diferencia = $fechaActual->diff($fechaNacimiento);

    return $diferencia->y;
}

echo "Iniciando la actualización de edades con precisión...<br>";

$alumnos_actualizados = 0;
$alumnosSinEdad = $coleccion->find([]);

foreach ($alumnosSinEdad as $alumno) {
    $curp = $alumno['curp'] ?? null;
    if ($curp) {
        $edad = calcularEdad($curp);
        if ($edad !== null) {
            $coleccion->updateOne(['curp' => $curp], ['$set' => ['edad' => $edad]]);
            $alumnos_actualizados++;
        }
    }
}

echo "Proceso de actualización de edades completado. Se actualizaron $alumnos_actualizados alumnos.<br>";