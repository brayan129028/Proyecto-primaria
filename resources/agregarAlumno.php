<?php
session_start();

// Verifica si el usuario es un administrador
if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: ../login.php');
    exit;
}

// Incluye la conexión a la base de datos (debe definir $coleccionAlumnos)
require_once __DIR__ . '/../backend/conexion.php';

$mensaje = "";

// Procesa el formulario al enviarse
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar_alumno'])) {
    // Captura y limpia los datos del formulario
    $curp = strtoupper(trim($_POST['curp'] ?? ''));
    $nombre = trim($_POST['nombre'] ?? '');
    $primerApellido = trim($_POST['primerApellido'] ?? '');
    $segundoApellido = trim($_POST['segundoApellido'] ?? '');
    $sexo = $_POST['sexo'] ?? '';
    $grado = $_POST['grado'] ?? '';
    $grupo = $_POST['grupo'] ?? '';
    $turno = $_POST['turno'] ?? '';
    $edad = $_POST['edad'] ?? null;
    $estatus_inicio = $_POST['estatus_inicio'] ?? 'Nuevo Ingreso';
    $estatus_fin = 'En Curso'; // Estado por defecto

    // Validación de CURP
    if (!preg_match('/^[A-Z0-9]{18}$/', $curp)) {
        $mensaje = "La CURP no tiene un formato válido.";
    }
    // Valida que los campos obligatorios no estén vacíos
    elseif ($curp && $nombre && $primerApellido && $sexo && $grado && $grupo && $turno && $edad) {
        // Busca si el alumno ya existe en la base de datos
        $alumnoExistente = $coleccionAlumnos->findOne(['curp' => $curp]);
        if ($alumnoExistente) {
            $mensaje = "Ya existe un alumno registrado con esa CURP.";
        } else {
            // Prepara el documento para insertar en MongoDB
            $nuevoAlumno = [
                'curp' => $curp,
                'nombre' => $nombre,
                'primerApellido' => $primerApellido,
                'segundoApellido' => $segundoApellido,
                'sexo' => $sexo,
                'grado' => $grado,
                'grupo' => $grupo,
                'turno' => $turno,
                'edad' => (int)$edad,
                'estatus_inicio' => $estatus_inicio,
                'estatus_fin' => $estatus_fin
            ];
            $insertResult = $coleccionAlumnos->insertOne($nuevoAlumno);

            // Confirma el éxito o el fracaso de la inserción
            if ($insertResult->getInsertedCount() === 1) {
                $mensaje = "Alumno agregado con éxito.";
                $_POST = []; // Limpia el formulario después de agregar
            } else {
                $mensaje = "Error al agregar alumno, intenta nuevamente.";
            }
        }
    } else {
        $mensaje = "Por favor completa todos los campos obligatorios.";
    }
}

// Define los grados y grupos para el select
$grados = [
    ['nombre' => '1', 'grupos' => ['1A', '1B']],
    ['nombre' => '2', 'grupos' => ['2A', '2B']],
    ['nombre' => '3', 'grupos' => ['3A', '3B']],
    ['nombre' => '4', 'grupos' => ['4A', '4B']],
    ['nombre' => '5', 'grupos' => ['5A', '5B']],
    ['nombre' => '6', 'grupos' => ['6A', '6B']],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <title>Agregar Alumno</title>
    <link rel="stylesheet" href="../styles/agregarAlumno.css" />
    <!-- Importar fuente desde Google Fonts (en tu <head>) -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap" rel="stylesheet">

</head>
<body>
    <h1>Agregar Alumno Nuevo</h1>
    <a href="../adminPanel.php">&larr; Regresar al Panel de Administración</a>

    <?php if ($mensaje): ?>
        <p class="<?= strpos($mensaje, 'Error') === 0 || strpos($mensaje, 'Por favor') === 0 || strpos($mensaje, 'Ya existe') === 0 || strpos($mensaje, 'La CURP') === 0 ? 'error' : 'mensaje' ?>">
            <?= htmlspecialchars($mensaje) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="">
        <label for="curp">CURP:</label>
        <input type="text" id="curp" name="curp" required maxlength="18" value="<?= htmlspecialchars($_POST['curp'] ?? '') ?>" oninput="calcularEdad()" />

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre" required value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>" />

        <label for="primerApellido">Primer Apellido:</label>
        <input type="text" id="primerApellido" name="primerApellido" required value="<?= htmlspecialchars($_POST['primerApellido'] ?? '') ?>" />

        <label for="segundoApellido">Segundo Apellido:</label>
        <input type="text" id="segundoApellido" name="segundoApellido" value="<?= htmlspecialchars($_POST['segundoApellido'] ?? '') ?>" />

        <label for="edad">Edad:</label>
        <input type="number" id="edad" name="edad" min="5" max="18" required value="<?= htmlspecialchars($_POST['edad'] ?? '') ?>" />

        <label for="sexo">Sexo:</label>
        <select id="sexo" name="sexo" required>
            <option value="">Selecciona...</option>
            <option value="M" <?= (($_POST['sexo'] ?? '') === 'M') ? 'selected' : '' ?>>Masculino</option>
            <option value="F" <?= (($_POST['sexo'] ?? '') === 'F') ? 'selected' : '' ?>>Femenino</option>
        </select>

        <label for="grado">Grado:</label>
        <select id="grado" name="grado" required onchange="actualizarGrupos()">
            <option value="">Selecciona grado...</option>
            <?php foreach ($grados as $grado): ?>
                <option value="<?= htmlspecialchars($grado['nombre']) ?>" <?= (($_POST['grado'] ?? '') === $grado['nombre']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($grado['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label for="grupo">Grupo:</label>
        <select id="grupo" name="grupo" required>
            <option value="">Selecciona grupo...</option>
        </select>

        <label for="turno">Turno:</label>
        <select id="turno" name="turno" required>
            <option value="">Selecciona turno...</option>
            <option value="Matutino" <?= (($_POST['turno'] ?? '') === 'Matutino') ? 'selected' : '' ?>>Matutino</option>
            <option value="Vespertino" <?= (($_POST['turno'] ?? '') === 'Vespertino') ? 'selected' : '' ?>>Vespertino</option>
        </select>
        
        <label for="estatus_inicio">Estatus de Ingreso:</label>
        <select id="estatus_inicio" name="estatus_inicio" required>
            <option value="Nuevo Ingreso" <?= (($_POST['estatus_inicio'] ?? '') === 'Nuevo Ingreso') ? 'selected' : '' ?>>Nuevo Ingreso (Inicio de Ciclo)</option>
            <option value="Alta" <?= (($_POST['estatus_inicio'] ?? '') === 'Alta') ? 'selected' : '' ?>>Alta (Durante el Ciclo)</option>
        </select>

        <button type="submit" name="agregar_alumno">Agregar Alumno</button>
    </form>

    <script>
        const grados = <?= json_encode($grados) ?>;

        function actualizarGrupos() {
            const selectGrado = document.getElementById('grado');
            const selectGrupo = document.getElementById('grupo');
            const gradoSeleccionado = selectGrado.value;

            selectGrupo.innerHTML = '<option value="">Selecciona grupo...</option>';

            if (!gradoSeleccionado) return;

            const grado = grados.find(g => g.nombre === gradoSeleccionado);
            if (!grado) return;

            grado.grupos.forEach(g => {
                const option = document.createElement('option');
                option.value = g;
                option.textContent = g;
                option.selected = (g === "<?= htmlspecialchars($_POST['grupo'] ?? '') ?>");
                selectGrupo.appendChild(option);
            });
        }

        function calcularEdad() {
            const curp = document.getElementById('curp').value;
            const edadInput = document.getElementById('edad');

            if (curp.length >= 10) {
                let year = parseInt(curp.substring(4, 6), 10);
                let month = parseInt(curp.substring(6, 8), 10);
                let day = parseInt(curp.substring(8, 10), 10);

                year = year <= 25 ? 2000 + year : 1900 + year;
                const today = new Date();
                let edad = today.getFullYear() - year;

                if (today.getMonth() + 1 < month || 
                   (today.getMonth() + 1 === month && today.getDate() < day)) {
                    edad--;
                }

                edadInput.value = edad;
            } else {
                edadInput.value = '';
            }
        }

        // Rellenar grupo si ya había seleccionado uno antes del POST
        actualizarGrupos();
    </script>
</body>
</html>
