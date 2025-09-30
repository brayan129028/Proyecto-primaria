<?php
// migrar_alumnos_1A.php
require '../backend/conexion.php';


// Datos de los alumnos de 6B
$maestro_6b = 'SANDRO OSCAR GARCIA MESA';
$grupo_6b = 'B';
$grado_6b = '6';
$turno_6b = 'MATUTINO';
$alumnos_6b = [
    ['curp' => 'CAAA130913HTCCLRA9', 'primerApellido' => 'CACHO', 'segundoApellido' => 'ALVAREZ', 'nombre' => 'ARAMIS SANTIAGO', 'sexo' => 'M'],
    ['curp' => 'COCM130327HVZHRNA6', 'primerApellido' => 'CHONG', 'segundoApellido' => 'CARDENAS', 'nombre' => 'MANUEL', 'sexo' => 'M'],
    ['curp' => 'FIRA130921MVZGYYA4', 'primerApellido' => 'FIGUEROA', 'segundoApellido' => 'RAYMUNDO', 'nombre' => 'AYLIN DE PAZ', 'sexo' => 'F'],
    ['curp' => 'GOZG131206MVZNCNA2', 'primerApellido' => 'GONZALEZ', 'segundoApellido' => 'ZACARIAS', 'nombre' => 'GENESIS YARUMI', 'sexo' => 'F'],
    ['curp' => 'JOCA130218HVZCRNA7', 'primerApellido' => 'JOACHIN', 'segundoApellido' => 'DE LA CRUZ', 'nombre' => 'ANGEL', 'sexo' => 'M'],
    ['curp' => 'JUDK130207MVZRZMA9', 'primerApellido' => 'JUAREZ', 'segundoApellido' => 'DIAZ', 'nombre' => 'KIMBERLY MONSERRAT', 'sexo' => 'F'],
    ['curp' => 'LOLE130628HVZPPMA4', 'primerApellido' => 'LOPEZ', 'segundoApellido' => 'LOPEZ', 'nombre' => 'EMILIO DE JESUS', 'sexo' => 'M'],
    ['curp' => 'LUGA121007MVZSRLA8', 'primerApellido' => 'LUIS', 'segundoApellido' => 'GARCIA', 'nombre' => 'ALONDRA', 'sexo' => 'F'],
    ['curp' => 'MEMN130508MVZNLMA8', 'primerApellido' => 'MENDOZA', 'segundoApellido' => 'MILAGROS', 'nombre' => 'NAOMI MARIEL', 'sexo' => 'F'],
    ['curp' => 'RORA130619HVZMDLA2', 'primerApellido' => 'ROMERO', 'segundoApellido' => 'RODRIGUEZ', 'nombre' => 'ALAN ITZAE', 'sexo' => 'M'],
    ['curp' => 'SAAC130121HVZNRRA8', 'primerApellido' => 'SANCHEZ', 'segundoApellido' => 'ARAGON', 'nombre' => 'CRISTIAN', 'sexo' => 'M'],
    ['curp' => 'SUCH130416HVZLHZA6', 'primerApellido' => 'SULVARAN', 'segundoApellido' => 'CHEVEZ', 'nombre' => 'HAZIEL ADRIAN', 'sexo' => 'M'],
    ['curp' => 'TOAC130718HVZLRRA6', 'primerApellido' => 'TOLEDO', 'segundoApellido' => 'ARMENGOL', 'nombre' => 'CARLOS CALEB', 'sexo' => 'M'],
    ['curp' => 'VASE130224HVZZNTA1', 'primerApellido' => 'VAZQUEZ', 'segundoApellido' => 'SANCHEZ', 'nombre' => 'ETHAN YARIEL', 'sexo' => 'M'],
    ['curp' => 'VASK130322MVZZNTA8', 'primerApellido' => 'VAZQUEZ', 'segundoApellido' => 'SANCHEZ', 'nombre' => 'KATHERINE', 'sexo' => 'F'],
    ['curp' => 'VELS130715HVZRLRA6', 'primerApellido' => 'VERA', 'segundoApellido' => 'LEAL', 'nombre' => 'SERGIO MIGUEL', 'sexo' => 'M'],
    ['curp' => 'VIGR131211HVZLNCA7', 'primerApellido' => 'VILLARREAL', 'segundoApellido' => 'GONZALEZ', 'nombre' => 'RICHARD YAHEL', 'sexo' => 'M'],
];

// Función para calcular la edad a partir de la CURP
function calcularEdad($curp) {
    if (strlen($curp) < 6) return null;
    $anoNacimiento = (int) substr($curp, 4, 2);
    $anoActual = (int) date('y');
    $siglo = ($anoNacimiento > $anoActual) ? 1900 : 2000;
    $ano = $siglo + $anoNacimiento;
    return date('Y') - $ano;
}

echo "Iniciando migración de alumnos de 6B...<br>";

$alumnos_migrados = 0;
foreach ($alumnos_6b as $alumno) {
    $existe = $coleccion->countDocuments(['curp' => $alumno['curp']]);
    if ($existe === 0) {
        $alumno['maestro'] = $maestro_6b;
        $alumno['grupo'] = $grupo_6b;
        $alumno['grado'] = $grado_6b;
        $alumno['turno'] = $turno_6b;
        $alumno['estatus_inicio'] = 'Nuevo Ingreso';
        $alumno['estatus_fin'] = 'En Curso';
        $alumno['edad'] = calcularEdad($alumno['curp']);

        $coleccion->insertOne($alumno);
        $alumnos_migrados++;
    }
}

echo "Migración de 6B completada. Se insertaron $alumnos_migrados alumnos nuevos.<br>";