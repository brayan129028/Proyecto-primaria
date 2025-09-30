<?php
require '../backend/conexion.php';

$grado = $_GET['grado'] ?? '';
$grupo = $_GET['grupo'] ?? '';

if ($grado === '' || $grupo === '') {
    die("Faltan los parámetros de grado y grupo.");
}

$materias = [
    'lenguajes' => 'LENGUAJES',
    'saberes_cientificos' => 'SABERES Y PENSAMIENTO CIENTÍFICO',
    'etica_naturaleza' => 'ÉTICA, NATURALEZA Y SOCIEDADES',
    'humano_comunitario' => 'DE LO HUMANO Y LO COMUNITARIO'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if ($data) {
        $coleccionRubricas = $cliente->primaria->rubricas;
        $coleccionRubricas->updateOne(
            [
                'grado' => $data['grado'],
                'grupo' => $data['grupo'],
                'materia' => $data['materia'],
                'parcial' => $data['parcial']
            ],
            ['$set' => ['criterios' => $data['criterios']]],
            ['upsert' => true]
        );
        echo json_encode(['ok' => true]);
        exit;
    }
}

$alumnos = $coleccion->find(
    ['grado' => $grado, 'grupo' => strtoupper($grupo)],
    ['sort' => ['primerApellido' => 1, 'segundoApellido' => 1, 'nombre' => 1]]
)->toArray();

$coleccionRubricas = $cliente->primaria->rubricas;
$rubricasExistentesCursor = $coleccionRubricas->find(['grado' => $grado, 'grupo' => strtoupper($grupo)]);
$rubricasExistentes = [];
foreach ($rubricasExistentesCursor as $r) {
    $rubricasExistentes[$r['materia'] . '_' . $r['parcial']] = $r['criterios'];
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Rúbrica <?= $grado ?>º <?= strtoupper($grupo) ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }

        label {
            margin-right: 10px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-top: 15px;
        }

        td,
        th {
            border: 1px solid #ccc;
            padding: 5px;
            text-align: center;
        }

        input[type="number"] {
            width: 70px;
        }

        input[type="text"] {
            width: 200px;
        }

        .final-parcial {
            font-weight: bold;
            background: #eee;
            padding: 5px;
            margin-top: 10px;
            display: inline-block;
        }

        .apartado-input {
            background-color: #eee;
            width: 100px;
            margin-right: 5px;
        }

        .criterio-line {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }

        .criterio-line input {
            margin-right: 5px;
        }

        .boton-criterio {
            margin: 10px 0;
        }

        thead th {
            background-color: #f2f2f2;
        }

        #vaciarParcialesBtn {
            margin-left: 10px;
        }

        #mensajeProceso {
            display: inline-block;
            margin-left: 10px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h1>Rúbrica - <?= $grado ?>º <?= strtoupper($grupo) ?> - <span id="tituloMateriaParcial"></span></h1>

    <label>Materia:</label>
    <select id="selectMateria">
        <?php foreach ($materias as $clave => $nombre): ?>
            <option value="<?= $clave ?>"><?= $nombre ?></option>
        <?php endforeach; ?>
    </select>

    <label>Parcial:</label>
    <select id="selectParcial">
        <option value="p1">Parcial 1</option>
        <option value="p2">Parcial 2</option>
        <option value="p3">Parcial 3</option>
    </select>

    <h2>Sección de Criterios</h2>
    <div id="criteriosContainer"></div>
    <button type="button" class="boton-criterio" onclick="agregarCriterio()">➕ Agregar criterio</button>
    <button type="button" id="vaciarParcialesBtn">📤 Vaciar a Parciales</button>
    <span id="mensajeProceso"></span>
    <br><br>
    <button type="button" onclick="window.location.href='calificaciones.php?grado=<?= $grado ?>&grupo=<?= strtoupper($grupo) ?>'">
        🔙 Regresar a Calificaciones
    </button>

    <h2>Calificaciones por alumno</h2>
    <table id="tablaAlumnos">
        <thead></thead>
        <tbody id="tbodyAlumnos"></tbody>
    </table>

    <div class="final-parcial">Final Parcial: <span id="finalParcial">0</span></div>
    <button type="button" onclick="guardarRubrica()">💾 Guardar Rúbrica</button>

    <script>
        const alumnos = <?php echo json_encode(array_map(fn($a) => [
                            'curp' => $a['curp'],
                            'nombre' => strtoupper($a['nombre'] . ' ' . $a['primerApellido'] . ' ' . $a['segundoApellido'])
                        ], $alumnos)); ?>;

        let rubricasData = <?php echo json_encode($rubricasExistentes); ?>;
        const selectMateria = document.getElementById('selectMateria');
        const selectParcial = document.getElementById('selectParcial');
        const criteriosContainer = document.getElementById('criteriosContainer');
        const tbodyAlumnos = document.getElementById('tbodyAlumnos');
        const tituloMateriaParcial = document.getElementById('tituloMateriaParcial');
        const mensajeProceso = document.getElementById('mensajeProceso');

        let criteriosActuales = [];

        function actualizarTitulo() {
            const materiaTexto = selectMateria.options[selectMateria.selectedIndex].text;
            const parcialTexto = selectParcial.options[selectParcial.selectedIndex].text;
            tituloMateriaParcial.textContent = `${materiaTexto} - ${parcialTexto}`;
        }

        function renderCriterios() {
            criteriosContainer.innerHTML = '';
            criteriosActuales.forEach((c, i) => {
                const div = document.createElement('div');
                div.className = 'criterio-line';
                div.innerHTML = `
        <input type="text" value="${c.nombre}" placeholder="Nombre criterio"
            oninput="criteriosActuales[${i}].nombre=this.value; renderAlumnos()">
        <input type="number" value="${c.cantidad}" min="1" class="apartado-input"
            oninput="criteriosActuales[${i}].cantidad=parseInt(this.value)||1; renderAlumnos()">
        <input type="number" value="${c.puntos}" min="0" max="10" class="apartado-input"
            oninput="criteriosActuales[${i}].puntos=parseFloat(this.value)||0; renderAlumnos()">
        <button type="button" onclick="eliminarCriterio(${i})">❌</button>`;
                criteriosContainer.appendChild(div);
            });
            renderAlumnos();
        }

        function agregarCriterio() {
            criteriosActuales.push({
                nombre: '',
                cantidad: 1,
                puntos: 0,
                puntosAlumnos: {}
            });
            renderCriterios();
        }

        function eliminarCriterio(index) {
            criteriosActuales.splice(index, 1);
            renderCriterios();
        }

        function renderAlumnos() {
            const encabezado = ['Alumno', ...criteriosActuales.map(c => c.nombre || 'Criterio'), 'Total'];
            const trHead = document.createElement('tr');
            encabezado.forEach(text => {
                const th = document.createElement('th');
                th.textContent = text;
                trHead.appendChild(th);
            });
            const thead = document.querySelector('#tablaAlumnos thead');
            thead.innerHTML = '';
            thead.appendChild(trHead);

            tbodyAlumnos.innerHTML = '';
            alumnos.forEach(a => {
                const tr = document.createElement('tr');
                tr.dataset.curp = a.curp;
                const tdAlumno = document.createElement('td');
                tdAlumno.textContent = a.nombre;
                tr.appendChild(tdAlumno);

                criteriosActuales.forEach((c, i) => {
                    if (!c.puntosAlumnos[a.curp]) c.puntosAlumnos[a.curp] = 0;
                    const td = document.createElement('td');
                    td.innerHTML = `<input type="number" min="0" max="${c.cantidad}" value="${c.puntosAlumnos[a.curp]}"
            oninput="criteriosActuales[${i}].puntosAlumnos['${a.curp}']=Math.min(parseFloat(this.value)||0, criteriosActuales[${i}].cantidad); calcularTotal()"/>`;
                    tr.appendChild(td);
                });

                const tdTotal = document.createElement('td');
                tdTotal.className = 'total-calificacion';
                tdTotal.textContent = '0';
                tr.appendChild(tdTotal);
                tbodyAlumnos.appendChild(tr);
            });

            calcularTotal();
        }

        function calcularTotal() {
            alumnos.forEach(a => {
                let total = 0;
                criteriosActuales.forEach(c => {
                    const val = c.puntosAlumnos[a.curp] || 0;
                    total += (val / c.cantidad) * c.puntos;
                });
                total = Math.min(total, 10);
                const fila = document.querySelector(`tr[data-curp='${a.curp}']`);
                if (fila) fila.querySelector('.total-calificacion').textContent = total.toFixed(1);
            });

            const suma = alumnos.reduce((acc, a) => {
                const fila = document.querySelector(`tr[data-curp='${a.curp}']`);
                return acc + parseFloat(fila.querySelector('.total-calificacion').textContent);
            }, 0);
            document.getElementById('finalParcial').textContent = alumnos.length ? (suma / alumnos.length).toFixed(1) : '0';
        }

        function guardarRubrica() {
            fetch('', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    grado: '<?= $grado ?>',
                    grupo: '<?= strtoupper($grupo) ?>',
                    materia: selectMateria.value,
                    parcial: selectParcial.value,
                    criterios: criteriosActuales
                })
            }).then(res => res.json()).then(res => {
                if (res.ok) alert('Rúbrica guardada correctamente');
            });
        }

        // ---------------------- VACIAR A PARCIALES ----------------------
        document.getElementById('vaciarParcialesBtn').addEventListener('click', () => {
            if (!confirm('¿Deseas vaciar los puntajes de la rúbrica a los parciales de cada alumno?')) return;

            mensajeProceso.textContent = 'En proceso...'; // Mostrar mensaje
            const materia = selectMateria.value;
            const parcialActual = selectParcial.value;
            const calificacion = {};

            alumnos.forEach(a => {
                const fila = document.querySelector(`tr[data-curp='${a.curp}']`);
                const total = parseFloat(fila.querySelector('.total-calificacion').textContent) || 0;
                if (!calificacion[a.curp]) calificacion[a.curp] = {};
                calificacion[a.curp][materia] = {};
                calificacion[a.curp][materia][parcialActual] = total;
            });

            const formData = new FormData();
            formData.append('grado', '<?= $grado ?>');
            formData.append('grupo', '<?= strtoupper($grupo) ?>');

            for (const curp in calificacion) {
                for (const mat in calificacion[curp]) {
                    for (const p in calificacion[curp][mat]) {
                        formData.append(`calificacion[${curp}][${mat}][${p}]`, calificacion[curp][mat][p]);
                    }
                }
            }

            fetch('calificaciones.php?grado=<?= $grado ?>&grupo=<?= strtoupper($grupo) ?>', {
                method: 'POST',
                body: formData
            }).then(res => res.text()).then(() => {
                mensajeProceso.textContent = 'Listo'; // Cambiar mensaje a listo
                location.reload();
            });
        });

        function cambiarRubrica() {
            const keyActual = `${selectMateria.dataset.lastValue || selectMateria.value}_${selectParcial.dataset.lastValue || selectParcial.value}`;
            rubricasData[keyActual] = criteriosActuales;

            const keyNuevo = `${selectMateria.value}_${selectParcial.value}`;
            criteriosActuales = rubricasData[keyNuevo] || [];

            renderCriterios();
            actualizarTitulo();

            selectMateria.dataset.lastValue = selectMateria.value;
            selectParcial.dataset.lastValue = selectParcial.value;
        }

        const rubricaKey = `${selectMateria.value}_${selectParcial.value}`;
        criteriosActuales = rubricasData[rubricaKey] || [];
        renderCriterios();
        actualizarTitulo();
        selectMateria.dataset.lastValue = selectMateria.value;
        selectParcial.dataset.lastValue = selectParcial.value;

        selectMateria.addEventListener('change', cambiarRubrica);
        selectParcial.addEventListener('change', cambiarRubrica);
    </script>

</body>

</html>