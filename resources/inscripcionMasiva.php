<?php
session_start();

if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

require_once __DIR__ . '/../backend/conexion.php';

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['archivo_nuevos_alumnos'])) {
    $archivo = $_FILES['archivo_nuevos_alumnos'];

    if ($archivo['error'] === UPLOAD_ERR_OK) {
        $file_handle = fopen($archivo['tmp_name'], 'r');
        if ($file_handle) {
            $fila_numero = 0;
            $alumnos_insertados = 0;
            $alumnos_existentes = 0;

            while (($data = fgetcsv($file_handle, 1000, ',')) !== false) {
                $fila_numero++;
                if ($fila_numero === 1) { // Omitir la fila de encabezados si existe
                    continue;
                }

                // Asegúrate de que el orden de las columnas coincida con el CSV
                $curp = trim($data[0] ?? '');
                $nombre = trim($data[1] ?? '');
                $primerApellido = trim($data[2] ?? '');
                $segundoApellido = trim($data[3] ?? '');
                $sexo = trim($data[4] ?? '');
                $edad = (int)trim($data[5] ?? 0);
                $grado = trim($data[6] ?? '');
                $grupo = trim($data[7] ?? '');
                $turno = trim($data[8] ?? '');
                $estatus_inicio = 'Nuevo Ingreso'; // Por definición, son nuevos
                $estatus_fin = 'En Curso';

                if ($curp && $nombre && $primerApellido && $sexo && $edad && $grado && $grupo && $turno) {
                    $alumnoExistente = $coleccionAlumnos->findOne(['curp' => $curp]);
                    if ($alumnoExistente) {
                        $alumnos_existentes++;
                    } else {
                        $nuevoAlumno = [
                            'curp' => $curp,
                            'nombre' => $nombre,
                            'primerApellido' => $primerApellido,
                            'segundoApellido' => $segundoApellido,
                            'sexo' => $sexo,
                            'edad' => $edad,
                            'grado' => $grado,
                            'grupo' => $grupo,
                            'turno' => $turno,
                            'estatus_inicio' => $estatus_inicio,
                            'estatus_fin' => $estatus_fin
                        ];
                        $coleccionAlumnos->insertOne($nuevoAlumno);
                        $alumnos_insertados++;
                    }
                }
            }
            fclose($file_handle);
            $mensaje = "Proceso completado. Se insertaron $alumnos_insertados nuevos alumnos. $alumnos_existentes alumnos ya existían.";
        } else {
            $mensaje = "Error al abrir el archivo.";
        }
    } else {
        $mensaje = "Error al subir el archivo.";
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Carga Masiva de Nuevos Alumnos</title>
    <link rel="stylesheet" href="../styles/cargaMasiva.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
    <div class="container">
        <a href="../adminPanel.php" class="btn-back" style="display:inline-flex;align-items:center;text-decoration:none;color:#333;font-size:16px;margin:18px 0 0 18px;">
            <i class="fas fa-arrow-left" style="margin-right:8px;"></i> Regresar al Panel
        </a>
        <h1>Carga Masiva de Alumnos de Nuevo Ingreso</h1>
        <p>Sube un archivo CSV para registrar a todos los nuevos alumnos de la escuela.</p>


        <p>El archivo debe tener las siguientes columnas en este orden y <b>sin encabezados</b>:
            <code>CURP, Nombre, Primer Apellido, Segundo Apellido, Sexo, Edad, Grado, Grupo, Turno</code>
        </p>

        <!-- Guía con imágenes -->
        <div class="guia-csv">
            <h2>Guía para generar el archivo CSV</h2>
            <ol>
                <li>No debe llevar encabezados. El orden de las columnas es:
                    <code>CURP, Nombre, Primer Apellido, Segundo Apellido, Sexo, Edad, Grado, Grupo, Turno</code>
                </li>
                <li>Abre tu archivo en Excel y da clic en <b>Archivo</b>.</li>
                <img src="../img/paso1.png" alt="Dar clic en Archivo">

                <li>Selecciona <b>Guardar como</b>.</li>
                <img src="../img/paso2.png" alt="Seleccionar Guardar como">

                <li>Elige la ubicación donde quieres guardar el archivo.</li>
                <img src="../img/paso3.png" alt="Elegir ubicación">

                <li>Asigna un nombre al archivo.</li>
                <img src="../img/paso4.png" alt="Asignar nombre">

                <li>Selecciona el formato <b>CSV (delimitado por comas)</b>.</li>
                <img src="../img/paso5.png" alt="Seleccionar formato CSV">

                <li>Haz clic en <b>Guardar</b> y acepta la advertencia que aparece.</li>
                <img src="../img/paso6.png" alt="Aceptar advertencia">

                <li>Abre el archivo guardado en <b>Bloc de Notas</b> para confirmar que la información se ve así:</li>
                <img src="../img/paso7.png" alt="Visualización en Bloc de Notas">
            </ol>
        </div>


        <?php if ($mensaje): ?>
            <div class="mensaje <?= strpos($mensaje, 'éxito') !== false ? 'exito' : 'error' ?>">
                <?= htmlspecialchars($mensaje) ?>
            </div>
        <?php endif; ?>

        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="archivo_nuevos_alumnos">Selecciona el archivo CSV:</label>
                <input type="file" name="archivo_nuevos_alumnos" id="archivo_nuevos_alumnos" accept=".csv" required>
            </div>
            <button type="submit">Procesar Archivo</button>
        </form>
    </div>
</body>

</html>