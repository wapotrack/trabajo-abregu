<?php
session_start();
include("funciones.php");

$error = "";
$mensaje = "";
$mostrarForm = false;

$id_mod = "";
$nombre = "";
$correo = "";
$edad = "";
$dni = "";
$telefono = "";
$clave = "";
$curso = "HTML";

if (isset($_REQUEST["id_buscar"]) && !empty($_REQUEST["id_buscar"])) {
    $idBuscar = trim($_REQUEST["id_buscar"]);
    if (!is_numeric($idBuscar)) {
        $error = "El ID debe ser numerico.";
    } else {
        include("conexion.php");
        $idNum = intval($idBuscar);
        $sql1 = "SELECT * FROM alumnos WHERE id_alumno=$idNum";
        $registros = mysqli_query($conexion, $sql1) or die("Problemas en el select: " . mysqli_error($conexion));
        if ($reg = mysqli_fetch_array($registros)) {
            $_SESSION["id_alumno_mod"] = $reg["id_alumno"];
            $id_mod = $reg["id_alumno"];
            $nombre = $reg["nombre"];
            $correo = $reg["correo"];
            $edad = $reg["edad"];
            $dni = $reg["dni"];
            $telefono = $reg["telefono"];
            $clave = $reg["clave"];
            $curso = $reg["curso"];
            $mostrarForm = true;
        } else {
            $error = "No se encontro ningun alumno con el ID " . $idNum;
        }
        mysqli_close($conexion);
    }
}

if (isset($_POST["guardar"])) {
    if (!isset($_SESSION["id_alumno_mod"])) {
        $error = "Primero busque un alumno por ID.";
    } else {
        $idViejo = intval($_SESSION["id_alumno_mod"]);
        $id_mod = $idViejo;
        $nombre = isset($_POST["nombre"]) ? trim($_POST["nombre"]) : "";
        $correo = isset($_POST["correo"]) ? trim($_POST["correo"]) : "";
        $edad = isset($_POST["edad"]) ? trim($_POST["edad"]) : "";
        $dni = isset($_POST["dni"]) ? trim($_POST["dni"]) : "";
        $telefono = isset($_POST["telefono"]) ? trim($_POST["telefono"]) : "";
        $clave = isset($_POST["clave"]) ? $_POST["clave"] : "";
        $curso = isset($_POST["curso"]) ? trim($_POST["curso"]) : "";
        $mostrarForm = true;

        $error = validarAlumno($nombre, $correo, $edad, $dni, $telefono, $clave, $curso);

        if ($error == "") {
            include("conexion.php");
            $sql1 = "SELECT * FROM alumnos WHERE id_alumno=$idViejo";
            $registros = mysqli_query($conexion, $sql1) or die("Problemas en el select: " . mysqli_error($conexion));
            if ($reg = mysqli_fetch_array($registros)) {
                $edadNum = intval($edad);
                $sql2 = "UPDATE alumnos SET nombre='$nombre', correo='$correo', edad=$edadNum, dni='$dni', telefono='$telefono', clave='$clave', curso='$curso' WHERE id_alumno=$idViejo";
                mysqli_query($conexion, $sql2) or die("Problemas en el update: " . mysqli_error($conexion));
                $mensaje = "Se realizo la modificacion correctamente.";
            } else {
                $error = "No se modifico porque el alumno no existe.";
            }
            mysqli_close($conexion);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Modificar Registro - TecnoArte</title>
</head>
<body>
  <h2>Modificar Registro de Alumno</h2>

  <h3>Paso 1: Buscar alumno por ID</h3>
  <form method="get" action="modificar_alumno.php">
    <label for="id_buscar">ID de alumno:</label>
    <input type="text" id="id_buscar" name="id_buscar" value="<?php echo isset($_REQUEST["id_buscar"]) ? $_REQUEST["id_buscar"] : ""; ?>">
    <input type="submit" value="Cargar Datos">
  </form>

  <?php
  if ($mensaje != "") {
      echo "<p><b>" . $mensaje . "</b></p>";
  }
  if ($error != "") {
      echo "<p><b>Errores:</b><br>" . $error . "</p>";
  }

  if ($mostrarForm) {
  ?>
    <hr>
    <h3>Paso 2: Editar datos del alumno ID <?php echo $id_mod; ?></h3>
    <form method="post" action="modificar_alumno.php">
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
          <td><input type="text" id="clave" name="clave" value="<?php echo $clave; ?>"></td>
        </tr>
        <tr>
          <td><label for="curso">Curso:</label></td>
          <td>
            <select id="curso" name="curso">
              <option value="HTML" <?php if ($curso == "HTML") echo "selected"; ?>>HTML</option>
              <option value="Python" <?php if ($curso == "Python") echo "selected"; ?>>Python</option>
              <option value="PHP" <?php if ($curso == "PHP") echo "selected"; ?>>PHP</option>
              <option value="Diseno GD" <?php if ($curso == "Diseno GD") echo "selected"; ?>>Diseno GD</option>
            </select>
          </td>
        </tr>
        <tr>
          <td colspan="2" align="center">
            <input type="submit" name="guardar" value="Guardar Cambios">
          </td>
        </tr>
      </table>
    </form>
  <?php
  }
  ?>

  <p><a href="listar_alumnos.php">Volver a la Tabla</a></p>
</body>
</html>
