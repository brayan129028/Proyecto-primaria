<?php
session_start();
require '../backend/conexion.php';

// Definición de las variables del grupo

$grupo = 'A';
$grado = '1';
$turno = 'MATUTINO';
// Obtener el nombre del maestro dinámicamente de la base de datos
$alumno_ejemplo = $coleccion->findOne(['grado' => $grado, 'grupo' => $grupo]);
$maestro = $alumno_ejemplo['maestro'] ?? 'Maestro no asignado';
// El array temporal de alumnos y el bucle de inserción han sido eliminados.
// Esta página ahora lee los datos directamente de la base de datos.

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $curp = $_POST['curp'];
    $alumno = $coleccion->findOne(['curp' => $curp]);
    if ($alumno) {
        if (isset($_POST['generar'])) {
            $matricula = generarMatricula($alumno);
            $coleccion->updateOne(['curp' => $curp], ['$set' => ['matricula' => $matricula]]);
        } elseif (isset($_POST['eliminarAlumno'])) {
            $coleccion->deleteOne(['curp' => $curp]);
        }
    }
}

function generarMatricula($a)
{
    return strtoupper(
        substr($a['curp'], 0, 2) .
            substr($a['curp'], -2) .
            substr($a['nombre'], 0, 2) .
            substr($a['primerApellido'], 0, 2) .
            substr($a['segundoApellido'], 0, 2) .
            $a['sexo'][0] .
            $a['grado'] .
            $a['grupo'] .
            substr($a['turno'], 0, 1)
    );
}

// La lista de alumnos se obtiene directamente de la base de datos de MongoDB
$lista = $coleccion->find(['grado' => $grado, 'grupo' => $grupo]);
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Alumnos <?= $grado . $grupo ?></title>
    <link rel="stylesheet" href="../styles/grupos.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <script>
        function filtrar() {
            let texto = document.getElementById("busqueda").value.toLowerCase();
            let filas = document.querySelectorAll("tbody tr");
            filas.forEach(fila => {
                fila.style.display = fila.innerText.toLowerCase().includes(texto) ? "" : "none";
            });
        }
    </script>
</head>

<body>
    <nav>
        <?php if (isset($_SESSION['usuario_tipo']) && $_SESSION['usuario_tipo'] === 'admin'): ?>
            <a href="../adminPanel.php" class="button-btn" style="display:inline-flex;align-items:center;text-decoration:none;color:#FFFFFF ;font-size:19px;margin:16px 1 1 18px;">
                <i class="fas fa-arrow-left" style="margin-right:8px;"></i> Regresar al Panel
            </a>
        <?php else: ?>
            <a href="logout.php" class="button-btn" style="display:inline-flex;align-items:center;text-decoration:none;color:#FFFFFF ;font-size:19px;margin:16px 1 1 18px;">
                <i class="fas fa-sign-out-alt" style="margin-right:8px;"></i> Cerrar sesión
            </a>
        <?php endif; ?>
        <div class="logo">Escuela Primaria Benito Juárez</div>
        <div class="nav-links">
            <a href="../index.php">Inicio</a>
            <a href="calificaciones.php?grado=1&grupo=A">Calificaciones</a>
            <a href="estadistica.php?grado=<?= $grado ?>&grupo=<?= $grupo ?>&turno=<?= $turno ?>&maestro=<?= urlencode($maestro) ?>">
                📊 Generar Estadística
            </a>
        </div>
    </nav>

    <h2>
        Alumnos de <?= $grado ?>° <?= $grupo ?> - Turno <?= $turno ?><br>
        <small>Maestra: <?= $maestro ?></small>
    </h2>
    <input type="text" id="busqueda" placeholder="Buscar alumno..." onkeyup="filtrar()">

    <table>
        <thead>
            <tr>
                <th>CURP</th>
                <th>Nombre</th>
                <th>Apellido Paterno</th>
                <th>Apellido Materno</th>
                <th>Sexo</th>
                <th>Edad</th>
                <th>Grado</th>
                <th>Grupo</th>
                <th>Turno</th>
                <th>Matrícula</th>
                <th>Acción</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lista as $alumno): ?>
                <tr>
                    <td><?= $alumno['curp'] ?></td>
                    <td><?= $alumno['nombre'] ?></td>
                    <td><?= $alumno['primerApellido'] ?></td>
                    <td><?= $alumno['segundoApellido'] ?></td>
                    <td><?= $alumno['sexo'] ?></td>
                    <td><?= $alumno['edad'] ?? '-' ?></td>
                    <td><?= $alumno['grado'] ?></td>
                    <td><?= $alumno['grupo'] ?></td>
                    <td><?= $alumno['turno'] ?></td>
                    <td><?= isset($alumno['matricula']) ? $alumno['matricula'] : '-' ?></td>
                    <td>
                        <form method="post" style="margin:0; display:inline;">
                            <input type="hidden" name="curp" value="<?= $alumno['curp'] ?>">
                            <?php if (!isset($alumno['matricula'])): ?>
                                <button name="generar" class="btn btn-generar">Generar matrícula</button>
                            <?php endif; ?>
                        </form>
                        <form method="post" style="margin:0; display:inline;"
                            onsubmit="return confirm('¿Seguro que quieres eliminar al alumno?')">
                            <input type="hidden" name="curp" value="<?= $alumno['curp'] ?>">
                            <button name="eliminarAlumno" class="btn btn-eliminar">🗑 Eliminar alumno</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>