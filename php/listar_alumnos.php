<?php
include("conexion.php");
$registros = mysqli_query($conexion, "SELECT * FROM alumnos") or die("Problemas en el select: " . mysqli_error($conexion));
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Tabla de Alumnos - TecnoArte</title>
</head>
<body>
  <h2>Tabla de Alumnos Registrados</h2>
  <p><a href="alta_alumno.php">Nuevo Registro</a> | <a href="buscar_alumno.php">Buscar por ID</a></p>

  <table border="1" cellpadding="6" cellspacing="0">
    <tr>
      <th>ID</th>
      <th>Nro Registro</th>
      <th>Nombre</th>
      <th>Correo</th>
      <th>Edad</th>
      <th>DNI</th>
      <th>Telefono</th>
      <th>Curso</th>
      <th>Fecha Registro</th>
      <th>Acciones</th>
    </tr>
    <?php
    while ($myrow = mysqli_fetch_array($registros)) {
    ?>
      <tr>
        <td><?php echo $myrow["id_alumno"]; ?></td>
        <td><?php echo $myrow["num_registro"]; ?></td>
        <td><?php echo $myrow["nombre"]; ?></td>
        <td><?php echo $myrow["correo"]; ?></td>
        <td><?php echo $myrow["edad"]; ?></td>
        <td><?php echo $myrow["dni"]; ?></td>
        <td><?php echo $myrow["telefono"]; ?></td>
        <td><?php echo $myrow["curso"]; ?></td>
        <td><?php echo $myrow["fecha_registro"]; ?></td>
        <td>
          <a href="modificar_alumno.php?id_buscar=<?php echo $myrow["id_alumno"]; ?>">Editar</a> |
          <a href="borrar_alumno.php?id_borrar=<?php echo $myrow["id_alumno"]; ?>">Borrar</a>
        </td>
      </tr>
    <?php
    }
    mysqli_close($conexion);
    ?>
  </table>
</body>
</html>
