<?php
session_start();

if (!isset($_SESSION['usuario_tipo']) || $_SESSION['usuario_tipo'] !== 'admin') {
    header('Location: ../login.php');  // Ajusta ruta si es necesario
    exit;
}

// Lista estática completa de grados y grupos
$grados = [
    [
        'nombre' => '1er grado',
        'grupos' => [
            ['nombre' => '1A'],
            ['nombre' => '1B'],
        ]
    ],
    [
        'nombre' => '2do grado',
        'grupos' => [
            ['nombre' => '2A'],
            ['nombre' => '2B'],
        ]
    ],
    [
        'nombre' => '3er grado',
        'grupos' => [
            ['nombre' => '3A'],
            ['nombre' => '3B'],
        ]
    ],
    [
        'nombre' => '4to grado',
        'grupos' => [
            ['nombre' => '4A'],
            ['nombre' => '4B'],
        ]
    ],
    [
        'nombre' => '5to grado',
        'grupos' => [
            ['nombre' => '5A'],
            ['nombre' => '5B'],
        ]
    ],
    [
        'nombre' => '6to grado',
        'grupos' => [
            ['nombre' => '6A'],
            ['nombre' => '6B'],
        ]
    ],
];

// Aquí suponemos que ya tienes $_SESSION['usuario_nombre'] y $grados definido
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <title>Panel de Administración</title>
    <link rel="stylesheet" href="styles/adminPanel.css">
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;600&family=Patrick+Hand&display=swap" rel="stylesheet">

</head>

<body>
    <!-- ========== SIDEBAR ========== -->
    <div class="sidebar">
        <h2>ESCUELA PRIMARIA LIC. BENITO JUAREZ</h2>

        <!-- Escudo -->
        <img src="img/jiji78.png" alt="Escudo Escuela" class="escudo">

        <!-- Avatar -->
        <img id="avatar" src="https://cdn-icons-png.flaticon.com/512/847/847969.png"
            alt="Avatar Directora" class="avatar">

        <!-- Input oculto -->
        <input type="file" id="inputFoto" accept="image/*" style="display:none;">

        <!-- Botón cambiar foto -->
        <button id="btnSubirFoto" class="btn-accion">Cambiar foto</button>

        <p>
            Bienvenida, <br>
            Directora <br>
            <?= htmlspecialchars($_SESSION['usuario_nombre']) ?>
        </p>

        <a href="resources/logout.php" class="logout">Cerrar sesión</a>
    </div>

    <!-- ========== MAIN ========== -->
    <div class="main">
        <h1>Panel de Administración</h1>

        <!-- Botones principales -->
        <div class="top-bar">
            <div class="botones">
                <a href="resources/agregarAlumno.php">
                    <button class="button-29 button-blue" role="button">➕ Agregar Alumno Nuevo</button>
                </a>
                <a href="resources/inscripcionMasiva.php">
                    <button class="button-29 button-orange" role="button">📂 Carga Masiva de Nuevos Alumnos</button>
                </a>
                <a href="resources/asignar_maestro.php">
                    <button class="button-29 button-purple" role="button">👨‍🏫 Asignar Maestro a Grupo</button>
                </a>
            </div>

            <!-- Acciones -->
            <div class="acciones">
                <h3>⚙️ Acciones de Administración</h3>
                <h3>⚠️ Se hace al final del Ciclo Escolar</h3>

                <form id="formPromover" action="./resources/actualizarAlumnos.php" method="POST">
                    <input type="hidden" name="promover" value="true">
                    <button type="button" class="btn-accion" id="btnPromover">⬆️ Promover Alumnos</button>
                </form>
            </div>
        </div>

        <!-- ================= GRADOS Y GRUPOS ================= -->
        <div class="fila-grados">
            <?php foreach ($grados as $grado): ?>
                <?php
                $numGrado = preg_replace('/\D/', '', $grado['nombre']);
                foreach ($grado['grupos'] as $grupo):
                    $archivoGrupo = 'resources/' . strtoupper($grupo['nombre']) . '.php';
                ?>
                    <div class="grupo-card grado-<?= $numGrado ?>"
                        onclick="window.location.href='<?= htmlspecialchars($archivoGrupo) ?>'">
                        <div class="grado-box"><?= htmlspecialchars($grado['nombre']) ?></div>
                        <div class="grupo-box">Grupo <?= htmlspecialchars(strtoupper($grupo['nombre'])) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </div>


        <!-- ========== MODAL ========== -->
        <div id="miModal" class="modal">
            <div class="modal-content">
                <p>⚠️ ¿Realmente deseas promover a todos los alumnos?</p>
                <p>Esta acción no se puede deshacer y actualizará los registros de toda la escuela.</p>
                <div class="modal-buttons">
                    <button id="btnContinuar">Continuar</button>
                    <button id="btnCancelar">Cancelar</button>
                </div>
            </div>
        </div>

        <script>
            // ==================== MODAL ====================
            const modal = document.getElementById('miModal');
            const btnPromover = document.getElementById('btnPromover');
            const btnContinuar = document.getElementById('btnContinuar');
            const btnCancelar = document.getElementById('btnCancelar');
            const form = document.getElementById('formPromover');

            btnPromover.onclick = () => {
                modal.style.display = 'flex';
            }

            btnContinuar.onclick = () => {
                modal.style.display = 'none';
                form.submit();
            }

            btnCancelar.onclick = () => {
                modal.style.display = 'none';
            }

            // ==================== AVATAR ====================
            const inputFoto = document.getElementById("inputFoto");
            const btnSubirFoto = document.getElementById("btnSubirFoto");
            const avatar = document.getElementById("avatar");

            if (localStorage.getItem("fotoDirectora")) {
                avatar.src = localStorage.getItem("fotoDirectora");
            }

            btnSubirFoto.addEventListener("click", () => {
                inputFoto.click();
            });

            inputFoto.addEventListener("change", (event) => {
                const file = event.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        avatar.src = e.target.result;
                        localStorage.setItem("fotoDirectora", e.target.result);
                    }
                    reader.readAsDataURL(file);
                }
            });
        </script>
</body>

</html>