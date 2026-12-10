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

if (isset($_POST["eliminar_nota"])) {
    $indice = isset($_POST["indice"]) && is_numeric($_POST["indice"]) ? intval($_POST["indice"]) : -1;
    $nuevoContenido = "";
    $num = 0;
    $encontrado = false;

    $archivo = fopen("../archivos/notas.txt", "r") or die("No se pudo abrir el archivo.");
    while (($linea = fgets($archivo)) !== false) {
        $linea = trim($linea);
        if ($linea != "") {
            if ($num == $indice) {
                $encontrado = true;
            } else {
                $nuevoContenido = $nuevoContenido . $linea . "\n";
            }
            $num++;
        }
    }
    fclose($archivo);

    if ($encontrado) {
        $archivo = fopen("../archivos/notas.txt", "w") or die("No se pudo abrir el archivo.");
        fwrite($archivo, $nuevoContenido);
        fclose($archivo);
        $mensaje = "Nota eliminada correctamente.";
    } else {
        $error = "No se encontro la nota a eliminar.";
    }
}

if (isset($_POST["modificar_nota"])) {
    $indice = isset($_POST["indice"]) && is_numeric($_POST["indice"]) ? intval($_POST["indice"]) : -1;
    $textoEditado = isset($_POST["texto_editar"]) ? trim($_POST["texto_editar"]) : "";

    if (empty($textoEditado)) {
        $error = "La nota no puede estar vacia.";
    } elseif (strlen($textoEditado) < 4) {
        $error = "La nota debe tener al menos 4 caracteres.";
    } else {
        $nuevoContenido = "";
        $num = 0;
        $encontrado = false;

        $archivo = fopen("../archivos/notas.txt", "r") or die("No se pudo abrir el archivo.");
        while (($linea = fgets($archivo)) !== false) {
            $linea = trim($linea);
            if ($linea != "") {
                if ($num == $indice) {
                    $fecha = date("Y-m-d H:i:s");
                    $nuevoContenido = $nuevoContenido . $fecha . " | " . $textoEditado . "\n";
                    $encontrado = true;
                } else {
                    $nuevoContenido = $nuevoContenido . $linea . "\n";
                }
                $num++;
            }
        }
        fclose($archivo);

        if ($encontrado) {
            $archivo = fopen("../archivos/notas.txt", "w") or die("No se pudo abrir el archivo.");
            fwrite($archivo, $nuevoContenido);
            fclose($archivo);
            $mensaje = "Nota modificada correctamente.";
        } else {
            $error = "No se encontro la nota a modificar.";
        }
    }
}

$indiceEditar = -1;
$textoParaEditar = "";

if (isset($_GET["editar"]) && is_numeric($_GET["editar"])) {
    $idx = intval($_GET["editar"]);
    $num = 0;
    $archivo = fopen("../archivos/notas.txt", "r") or die("No se pudo abrir el archivo.");
    while (($linea = fgets($archivo)) !== false) {
        $linea = trim($linea);
        if ($linea != "") {
            if ($num == $idx) {
                $indiceEditar = $idx;
                $textoParaEditar = $linea;
            }
            $num++;
        }
    }
    fclose($archivo);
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

  <?php
  if ($mensaje != "") {
      echo "<p><b>" . $mensaje . "</b></p>";
  }
  if ($error != "") {
      echo "<p><b>" . $error . "</b></p>";
  }
  ?>

  <?php if ($indiceEditar >= 0) { ?>
    <h3>Modificar Nota #<?php echo $indiceEditar + 1; ?></h3>
    <form method="post" action="archivos.php">
      <input type="hidden" name="indice" value="<?php echo $indiceEditar; ?>">
      <label for="texto_editar">Nuevo texto de la nota:</label>
      <input type="text" id="texto_editar" name="texto_editar" size="50" value="<?php echo $textoParaEditar; ?>">
      <input type="submit" name="modificar_nota" value="Guardar Cambios">
      <a href="archivos.php">Cancelar</a>
    </form>
  <?php } else { ?>
    <h3>Agregar Nota en notas.txt</h3>
    <form method="post" action="archivos.php">
      <label for="nueva_nota">Texto de la nota:</label>
      <input type="text" id="nueva_nota" name="nueva_nota" size="50">
      <input type="submit" name="guardar_nota" value="Guardar Nota">
    </form>
  <?php } ?>

  <hr>

  <h3>Contenido de notas.txt</h3>
  <table border="1" cellpadding="6" cellspacing="0">
    <tr>
      <th>#</th>
      <th>Nota</th>
      <th>Acciones</th>
    </tr>
    <?php
    $num = 0;
    $archivo = fopen("../archivos/notas.txt", "r") or die("No se pudo abrir el archivo.");
    while (($linea = fgets($archivo)) !== false) {
        $linea = trim($linea);
        if ($linea != "") {
            echo "<tr>";
            echo "<td>" . ($num + 1) . "</td>";
            echo "<td>" . $linea . "</td>";
            echo "<td>";
            echo '<a href="archivos.php?editar=' . $num . '">Modificar</a> ';
            echo '<form method="post" action="archivos.php" style="display:inline;">';
            echo '<input type="hidden" name="indice" value="' . $num . '">';
            echo '<input type="submit" name="eliminar_nota" value="Eliminar">';
            echo '</form>';
            echo "</td>";
            echo "</tr>";
            $num++;
        }
    }
    fclose($archivo);
    ?>
  </table>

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
