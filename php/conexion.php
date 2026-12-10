<?php
$servidor = "sql202.infinityfree.com";
$usuario = "if0_43659135";
$pass = "if0_43659135";
$base = "if0_43659135_abregu";
$conexion = mysqli_connect($servidor, $usuario, $pass, $base) or die("Problemas en la conexion");

$sqlTabla = "CREATE TABLE IF NOT EXISTS alumnos (
  id_alumno INT AUTO_INCREMENT PRIMARY KEY,
  num_registro INT NOT NULL,
  nombre VARCHAR(100) NOT NULL,
  correo VARCHAR(120) NOT NULL,
  edad INT NOT NULL,
  dni VARCHAR(8) NOT NULL,
  telefono VARCHAR(20) NOT NULL,
  clave VARCHAR(100) NOT NULL,
  curso VARCHAR(40) NOT NULL,
  fecha_registro DATETIME NOT NULL
)";
mysqli_query($conexion, $sqlTabla) or die("Problemas al crear la tabla: " . mysqli_error($conexion));
?>
