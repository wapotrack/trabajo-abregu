<?php
include("funciones.php");

$visitas = contadorVisitas();
$fechaActual = date("Y-m-d H:i:s");
$fechaSegundos = strtotime($fechaActual);
$dia = date("j", $fechaSegundos);
$mes = intval(date("n", $fechaSegundos));
$anio = date("Y", $fechaSegundos);
$hora = date("H:i:s", $fechaSegundos);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Inicio - TecnoArte</title>
</head>
<body>
  <h2>Bienvenido a TecnoArte - Academia y Taller Digital</h2>
  <p>Sitio web desarrollado durante el ciclo lectivo que integra manejo de archivos TXT, base de datos MySQL, imagenes dinamicas con libreria GD y formularios HTML con PHP.</p>

  <table border="1" cellpadding="8" cellspacing="0">
    <tr>
      <th>Contador de Visitas (contadorV.txt)</th>
      <th>Fecha Actual</th>
      <th>Hora Actual</th>
    </tr>
    <tr>
      <td align="center"><b><?php echo $visitas; ?></b></td>
      <td align="center"><?php echo "Hoy es el dia " . $dia . " del mes " . nombreMes($mes) . " del ano " . $anio; ?></td>
      <td align="center"><?php echo $hora; ?></td>
    </tr>
  </table>

  <hr>

  <h3>Secciones Disponibles</h3>
  <ul>
    <li><b>Base de Datos:</b> <a href="alta_alumno.php">Nuevo Registro</a> | <a href="listar_alumnos.php">Tabla de Alumnos</a> | <a href="buscar_alumno.php">Buscar por ID</a> | <a href="modificar_alumno.php">Modificar</a> | <a href="borrar_alumno.php">Borrar</a></li>
    <li><b>Archivos TXT:</b> <a href="archivos.php">Ver contadores, historial de registros y notas</a></li>
    <li><b>Imagenes GD:</b> <a href="imagenes.php">Generar patrones de lineas, circulos y credencial PNG</a></li>
    <li><b>Formularios y Calculos:</b> <a href="fechas.php">Fechas y Zodiaco</a> | <a href="pedidos.php">Pedidos por GET</a> | <a href="comparador.php">Comparador de Precios</a></li>
  </ul>
</body>
</html>
