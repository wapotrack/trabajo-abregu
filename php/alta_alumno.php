<?php
include("funciones.php");

$error = "";
$mensaje = "";

$nombre = "";
$correo = "";
$edad = "";
$dni = "";
$telefono = "";
$clave = "";
$curso = "HTML";

if (isset($_POST["enviar"])) {
    $nombre = isset($_POST["nombre"]) ? trim($_POST["nombre"]) : "";
    $correo = isset($_POST["correo"]) ? trim($_POST["correo"]) : "";
    $edad = isset($_POST["edad"]) ? trim($_POST["edad"]) : "";
    $dni = isset($_POST["dni"]) ? trim($_POST["dni"]) : "";
    $telefono = isset($_POST["telefono"]) ? trim($_POST["telefono"]) : "";
    $clave = isset($_POST["clave"]) ? $_POST["clave"] : "";
    $curso = isset($_POST["curso"]) ? trim($_POST["curso"]) : "";

    $error = validarAlumno($nombre, $correo, $edad, $dni, $telefono, $clave, $curso);

    if ($error == "") {
        include("conexion.php");

        $numRegistro = siguienteNumeroRegistro();
        $fechaRegistro = date("Y-m-d H:i:s");
        $edadNum = intval($edad);

        $sql = "INSERT INTO alumnos (num_registro, nombre, correo, edad, dni, telefono, clave, curso, fecha_registro) VALUES ($numRegistro, '$nombre', '$correo', $edadNum, '$dni', '$telefono', '$clave', '$curso', '$fechaRegistro')";
        mysqli_query($conexion, $sql) or die("Problemas en el insert: " . mysqli_error($conexion));
        mysqli_close($conexion);

        $archivo = fopen("../archivos/registros.txt", "a");
        if ($archivo) {
            fwrite($archivo, "Registro #" . $numRegistro . " | " . $fechaRegistro . " | " . $nombre . " | DNI: " . $dni . " | Curso: " . $curso . "\n");
            fclose($archivo);
        }

        $mensaje = "El alumno pudo inscribirse. Nro de registro: #" . $numRegistro . " - Fecha y hora: " . $fechaRegistro;
        $nombre = "";
        $correo = "";
        $edad = "";
        $dni = "";
        $telefono = "";
        $clave = "";
        $curso = "HTML";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Nuevo Registro - TecnoArte</title>
</head>
<body>
  <h2>Nuevo Registro de Alumno</h2>
  <p>Complete todos los campos. Se valida DNI de 8 digitos, contrasena segura y edad minima segun el curso.</p>

  <?php
  if ($mensaje != "") {
      echo "<p><b>" . $mensaje . "</b></p>";
  }
  if ($error != "") {
      echo "<p><b>Errores encontrados:</b><br>" . $error . "</p>";
  }
  ?>

  <form method="post" action="alta_alumno.php">
    <table border="1" cellpadding="6" cellspacing="0">
      <tr>
        <td><label for="nombre">Nombre:</label></td>
        <td><input type="text" id="nombre" name="nombre" value="<?php echo $nombre; ?>"></td>
      </tr>
      <tr>
        <td><label for="correo">Correo:</label></td>
        <td><input type="text" id="correo" name="correo" value="<?php echo $correo; ?>"></td>
      </tr>
      <tr>
        <td><label for="edad">Edad:</label></td>
        <td><input type="text" id="edad" name="edad" value="<?php echo $edad; ?>"></td>
      </tr>
      <tr>
        <td><label for="dni">DNI (8 digitos):</label></td>
        <td><input type="text" id="dni" name="dni" maxlength="8" value="<?php echo $dni; ?>"></td>
      </tr>
      <tr>
        <td><label for="telefono">Telefono:</label></td>
        <td><input type="text" id="telefono" name="telefono" value="<?php echo $telefono; ?>"></td>
      </tr>
      <tr>
        <td><label for="clave">Contrasena:</label></td>
        <td><input type="password" id="clave" name="clave" value="<?php echo $clave; ?>"></td>
      </tr>
      <tr>
        <td><label for="curso">Curso:</label></td>
        <td>
          <select id="curso" name="curso">
            <option value="HTML" <?php if ($curso == "HTML") echo "selected"; ?>>HTML (minimo 10 anos)</option>
            <option value="Python" <?php if ($curso == "Python") echo "selected"; ?>>Python (minimo 11 anos)</option>
            <option value="PHP" <?php if ($curso == "PHP") echo "selected"; ?>>PHP (minimo 12 anos)</option>
            <option value="Diseno GD" <?php if ($curso == "Diseno GD") echo "selected"; ?>>Diseno GD (minimo 10 anos)</option>
          </select>
        </td>
      </tr>
      <tr>
        <td colspan="2" align="center">
          <input type="submit" name="enviar" value="Registrar Alumno">
          <input type="reset" value="Limpiar">
        </td>
      </tr>
    </table>
  </form>

  <p><b>Requisitos de contrasena:</b> al menos 1 minuscula, 1 mayuscula, 1 numero y 1 caracter especial (!@#$%&amp;*?.+_:;=-).</p>
  <p><a href="listar_alumnos.php">Ver Tabla de Alumnos</a></p>
</body>
</html>
