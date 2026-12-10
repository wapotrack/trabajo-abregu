<?php
$encontrado = false;
$error = "";
$criterio = "id";
$valor = "";

$id_alumno = "";
$num_registro = "";
$nombre = "";
$correo = "";
$edad = "";
$dni = "";
$telefono = "";
$curso = "";
$fecha_registro = "";

if (isset($_POST["buscar"])) {
    $criterio = isset($_POST["criterio"]) ? $_POST["criterio"] : "id";
    $valor = isset($_POST["valor"]) ? trim($_POST["valor"]) : "";

    if (empty($valor)) {
        $error = "Ingrese un numero para buscar.";
    } elseif (!is_numeric($valor)) {
        $error = "El valor ingresado debe ser numerico.";
    } else {
        include("conexion.php");
        if ($criterio == "dni") {
            $sql = "SELECT * FROM alumnos WHERE dni='$valor'";
        } else {
            $idNum = intval($valor);
            $sql = "SELECT * FROM alumnos WHERE id_alumno=$idNum";
        }

        $registros = mysqli_query($conexion, $sql) or die("Problemas en el select: " . mysqli_error($conexion));
        if ($reg = mysqli_fetch_array($registros)) {
            $encontrado = true;
            $id_alumno = $reg["id_alumno"];
            $num_registro = $reg["num_registro"];
            $nombre = $reg["nombre"];
            $correo = $reg["correo"];
            $edad = $reg["edad"];
            $dni = $reg["dni"];
            $telefono = $reg["telefono"];
            $curso = $reg["curso"];
            $fecha_registro = $reg["fecha_registro"];
        } else {
            $error = "No se encontro ningun alumno con ese dato.";
        }
        mysqli_close($conexion);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Buscar Alumno - TecnoArte</title>
</head>
<body>
  <h2>Buscar Alumno por ID o DNI</h2>

  <form method="post" action="buscar_alumno.php">
    <table border="1" cellpadding="6" cellspacing="0">
      <tr>
        <td>Buscar por:</td>
        <td>
          <input type="radio" name="criterio" value="id" <?php if ($criterio == "id") echo "checked"; ?>> ID
          <input type="radio" name="criterio" value="dni" <?php if ($criterio == "dni") echo "checked"; ?>> DNI
        </td>
      </tr>
      <tr>
        <td><label for="valor">Numero:</label></td>
        <td><input type="text" id="valor" name="valor" value="<?php echo $valor; ?>"></td>
      </tr>
      <tr>
        <td colspan="2" align="center">
          <input type="submit" name="buscar" value="Buscar">
        </td>
      </tr>
    </table>
  </form>

  <?php
  if ($error != "") {
      echo "<p><b>" . $error . "</b></p>";
  }

  if ($encontrado) {
  ?>
    <h3>Resultado Encontrado</h3>
    <table border="1" cellpadding="6" cellspacing="0">
      <tr><th>Campo</th><th>Valor</th></tr>
      <tr><td>ID</td><td><?php echo $id_alumno; ?></td></tr>
      <tr><td>Nro Registro</td><td><?php echo $num_registro; ?></td></tr>
      <tr><td>Nombre</td><td><?php echo $nombre; ?></td></tr>
      <tr><td>Correo</td><td><?php echo $correo; ?></td></tr>
      <tr><td>Edad</td><td><?php echo $edad; ?></td></tr>
      <tr><td>DNI</td><td><?php echo $dni; ?></td></tr>
      <tr><td>Telefono</td><td><?php echo $telefono; ?></td></tr>
      <tr><td>Curso</td><td><?php echo $curso; ?></td></tr>
      <tr><td>Fecha Registro</td><td><?php echo $fecha_registro; ?></td></tr>
    </table>
    <p>
      <a href="modificar_alumno.php?id_buscar=<?php echo $id_alumno; ?>">Modificar</a> |
      <a href="borrar_alumno.php?id_borrar=<?php echo $id_alumno; ?>">Borrar</a> |
      <a href="imagenes.php?id_alumno=<?php echo $id_alumno; ?>">Ver Credencial PNG</a>
    </p>
  <?php
  }
  ?>
</body>
</html>
