<?php
$mensaje = "";
$error = "";

if (isset($_REQUEST["id_borrar"]) && !empty($_REQUEST["id_borrar"])) {
    $idTexto = trim($_REQUEST["id_borrar"]);
    if (!is_numeric($idTexto)) {
        $error = "El ID ingresado debe ser numerico.";
    } else {
        include("conexion.php");
        $id_alumno = intval($idTexto);

        $consulta = mysqli_query($conexion, "SELECT * FROM alumnos WHERE id_alumno=$id_alumno") or die("Problemas en el select: " . mysqli_error($conexion));
        if ($fila = mysqli_fetch_array($consulta)) {
            $sql = "DELETE FROM alumnos WHERE id_alumno=$id_alumno";
            mysqli_query($conexion, $sql) or die("Problemas en el delete: " . mysqli_error($conexion));
            $mensaje = "Alumno borrado con exito (ID " . $id_alumno . " - " . $fila["nombre"] . ").";
        } else {
            $error = "No existe ningun alumno con el ID " . $id_alumno . ".";
        }
        mysqli_close($conexion);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Borrar Registro - TecnoArte</title>
</head>
<body>
  <h2>Borrar Registro de Alumno</h2>

  <?php
  if ($mensaje != "") {
      echo "<p><b>" . $mensaje . "</b></p>";
  }
  if ($error != "") {
      echo "<p><b>" . $error . "</b></p>";
  }
  ?>

  <form method="post" action="borrar_alumno.php">
    <table border="1" cellpadding="6" cellspacing="0">
      <tr>
        <td><label for="id_borrar">ID del Alumno a borrar:</label></td>
        <td><input type="text" id="id_borrar" name="id_borrar"></td>
      </tr>
      <tr>
        <td colspan="2" align="center">
          <input type="submit" value="Borrar Alumno">
        </td>
      </tr>
    </table>
  </form>

  <p><a href="listar_alumnos.php">Ver Tabla de Alumnos</a></p>
</body>
</html>
