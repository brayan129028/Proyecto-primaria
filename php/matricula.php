<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Matrículas Escuela Primaria</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f6f9;
      padding: 30px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      border-radius: 10px;
      overflow: hidden;
    }
    th, td {
      padding: 10px 12px;
      border: 1px solid #ddd;
      text-align: center;
    }
    th {
      background-color: #2d98da;
      color: white;
    }
    tr:nth-child(even) {
      background-color: #f2f2f2;
    }
    .matricula {
      font-weight: bold;
      color: #2c3e50;
    }
    button {
      padding: 6px 12px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
    }
    .generar {
      background-color: #27ae60;
      color: white;
    }
    .eliminar {
      background-color: #c0392b;
      color: white;
    }
    button:hover {
      opacity: 0.9;
    }
  </style>
</head>
<body>

  <h2 style="text-align: center;">Gestión de Matrículas</h2>

  <table id="tablaAlumnos">
    <thead>
      <tr>
        <th>Nombre</th>
        <th>Apellido Paterno</th>
        <th>Apellido Materno</th>
        <th>CURP</th>
        <th>Sexo</th>
        <th>Matrícula</th>
        <th>Acción</th>
      </tr>
    </thead>
    <tbody>
      <tr data-id="0">
        <td>José</td>
        <td>García</td>
        <td>López</td>
        <td>GALJ060321HVERZ08</td>
        <td>H</td>
        <td class="matricula">—</td>
        <td><button class="generar" onclick="generarMatricula(this)">Generar Matrícula</button></td>
      </tr>
      <tr data-id="1">
        <td>María</td>
        <td>Pérez</td>
        <td>Ramírez</td>
        <td>PERM081219MVERZ01</td>
        <td>M</td>
        <td class="matricula">—</td>
        <td><button class="generar" onclick="generarMatricula(this)">Generar Matrícula</button></td>
      </tr>
      <tr data-id="2">
        <td>Ángel</td>
        <td>Hernández</td>
        <td>Martínez</td>
        <td>HEMC050512HDFRL03</td>
        <td>H</td>
        <td class="matricula">—</td>
        <td><button class="generar" onclick="generarMatricula(this)">Generar Matrícula</button></td>
      </tr>
    </tbody>
  </table>

  <script>
    function quitarAcentos(texto) {
      return texto.normalize("NFD").replace(/[\u0300-\u036f]/g, "");
    }

    function crearMatricula(nombre, apePat, apeMat, curp, sexo) {
      const año = "20";
      const n = quitarAcentos(nombre).substring(0, 3).toUpperCase().padEnd(3, 'X');
      const p = quitarAcentos(apePat).substring(0, 3).toUpperCase().padEnd(3, 'X');
      const m = quitarAcentos(apeMat).substring(0, 3).toUpperCase().padEnd(3, 'X');
      const c = quitarAcentos(curp).slice(-3).toUpperCase();
      return año + n + p + m + sexo.toUpperCase() + c;
    }

    function generarMatricula(btn) {
      const fila = btn.closest('tr');
      const id = fila.getAttribute('data-id');
      const celdas = fila.getElementsByTagName('td');

      const nombre = celdas[0].textContent.trim();
      const apePat = celdas[1].textContent.trim();
      const apeMat = celdas[2].textContent.trim();
      const curp = celdas[3].textContent.trim();
      const sexo = celdas[4].textContent.trim();

      const matricula = crearMatricula(nombre, apePat, apeMat, curp, sexo);
      celdas[5].textContent = matricula;
      localStorage.setItem(`matricula_${id}`, matricula);

      btn.textContent = "Eliminar Matrícula";
      btn.className = "eliminar";
      btn.onclick = function () { eliminarMatricula(this); };
    }

    function eliminarMatricula(btn) {
      const fila = btn.closest('tr');
      const id = fila.getAttribute('data-id');
      const celdas = fila.getElementsByTagName('td');

      celdas[5].textContent = "—";
      localStorage.removeItem(`matricula_${id}`);

      btn.textContent = "Generar Matrícula";
      btn.className = "generar";
      btn.onclick = function () { generarMatricula(this); };
    }

    window.onload = function () {
      const filas = document.querySelectorAll("#tablaAlumnos tbody tr");
      filas.forEach(fila => {
        const id = fila.getAttribute('data-id');
        const matriculaGuardada = localStorage.getItem(`matricula_${id}`);
        const celdas = fila.getElementsByTagName('td');
        const boton = fila.querySelector("button");

        if (matriculaGuardada) {
          celdas[5].textContent = matriculaGuardada;
          boton.textContent = "Eliminar Matrícula";
          boton.className = "eliminar";
          boton.onclick = function () { eliminarMatricula(this); };
        }
      });
    };
  </script>

</body>
</html>
