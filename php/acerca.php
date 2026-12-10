<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Sobre el Proyecto - TecnoArte</title>
</head>
<body>
  <h2>Sobre el Proyecto: TecnoArte</h2>

  <h3>Tematica del Proyecto</h3>
  <p><b>TecnoArte - Academia y Taller Digital</b> es un sitio web educativo que reune los contenidos trabajados en el ciclo lectivo: gestion de alumnos en base de datos MySQL, lectura y escritura de archivos de texto, generacion de imagenes PNG con la libreria PHP GD y formularios HTML procesados en PHP.</p>

  <h3>Tecnologias Utilizadas</h3>
  <ul>
    <li><b>HTML:</b> Estructura de paginas, menu lateral con nav e iframe, tablas y formularios (text, password, date, radio, checkbox y select).</li>
    <li><b>PHP:</b> Procesamiento de datos con $_POST, $_GET y $_REQUEST, sesiones con session_start() y $_SESSION, validaciones con isset, empty, strlen, is_numeric y preg_match, manejo de fechas con date() y strtotime(), manejo de archivos con fopen, fgets, fread, fwrite y fclose, y ciclos for y while.</li>
    <li><b>MySQL (mysqli):</b> Conexion y operaciones INSERT, SELECT, UPDATE y DELETE sobre la tabla alumnos.</li>
    <li><b>Libreria PHP GD:</b> Dibujo de imagenes PNG con imageCreate, imageColorAllocate, imageline, imagestring, imagestringup y la funcion circulo() con sin y cos.</li>
  </ul>

  <h3>Principales Desafios Enfrentados</h3>
  <ul>
    <li>Unificar los cuatro ejes del ano (archivos, base de datos, imagenes GD y formularios) dentro de una misma tematica ordenada y facil de usar.</li>
    <li>Habilitar extension=gd en el archivo php.ini de XAMPP y convertir coordenadas a enteros con intval() al dibujar en GD.</li>
    <li>Aplicar validaciones en el servidor para campos vacios, DNI de 8 digitos, contrasena segura con preg_match y edad minima por curso.</li>
    <li>Utilizar sesiones PHP para conservar el ID del alumno al ejecutar la modificacion con UPDATE.</li>
  </ul>
</body>
</html>
