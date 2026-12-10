<?php
include("funciones.php");

$mensaje = "";
$error = "";

if (isset($_POST["guardar_nota"])) {
    $textoNota = isset($_POST["nueva_nota"]) ? trim($_POST["nueva_nota"]) : "";
    if (empty($textoNota)) {
        $error = "La nota no puede estar vacia.";
    } elseif (strlen($textoNota) < 4) {
        $error = "La nota debe tener al menos 4 caracteres.";
    } else {
        $fecha = date("Y-m-d H:i:s");
        $archivo = fopen("../archivos/notas.txt", "a") or die("No se pudo abrir el archivo.");
        fwrite($archivo, $fecha . " | " . $textoNota . "\n");
        fclose($archivo);
        $mensaje = "Nota guardada correctamente en notas.txt.";
    }
}

$visitas = leerContador("../archivos/contadorV.txt");
$nroRegistro = leerContador("../archivos/contadorR.txt");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Archivos TXT - TecnoArte</title>
</head>
<body>
  <h2>Manejo de Archivos de Texto (.txt)</h2>

  <table border="1" cellpadding="6" cellspacing="0">
    <tr>
      <th>Archivo</th>
      <th>Valor Actual</th>
    </tr>
    <tr>
      <td>contadorV.txt (Visitas)</td>
      <td><b><?php echo $visitas; ?></b></td>
    </tr>
    <tr>
      <td>contadorR.txt (Ultimo Nro Registro)</td>
      <td><b><?php echo $nroRegistro; ?></b></td>
    </tr>
  </table>

  <hr>

  <h3>Agregar Nota en notas.txt</h3>
  <?php
  if ($mensaje != "") {
      echo "<p><b>" . $mensaje . "</b></p>";
  }
  if ($error != "") {
      echo "<p><b>" . $error . "</b></p>";
  }
  ?>

  <form method="post" action="archivos.php">
    <label for="nueva_nota">Texto de la nota:</label>
    <input type="text" id="nueva_nota" name="nueva_nota" size="50">
    <input type="submit" name="guardar_nota" value="Guardar Nota">
  </form>

  <hr>

  <h3>Contenido de notas.txt</h3>
  <?php
  $archivo = fopen("../archivos/notas.txt", "r") or die("No se pudo abrir el archivo.");
  while (($linea = fgets($archivo)) !== false) {
      $linea = trim($linea);
      if ($linea != "") {
          echo "Dato leido: " . $linea . "<br>";
      }
  }
  fclose($archivo);
  ?>

  <hr>

  <h3>Historial de Registros (registros.txt)</h3>
  <?php
  $archivo = fopen("../archivos/registros.txt", "r") or die("No se pudo abrir el archivo.");
  while (($linea = fgets($archivo)) !== false) {
      $linea = trim($linea);
      if ($linea != "") {
          echo "Dato leido: " . $linea . "<br>";
      }
  }
  fclose($archivo);
  ?>
</body>
</html>
