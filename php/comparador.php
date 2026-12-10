<?php
function validarPrecio($valor, $etiqueta) {
    if ($valor !== "" && (!is_numeric($valor) || $valor < 0)) {
        return "El precio de " . $etiqueta . " debe ser un numero positivo.<br>";
    }
    return "";
}

function calcularPromedio($p1, $p2, $p3) {
    $suma = 0;
    $cant = 0;
    if ($p1 !== "" && is_numeric($p1)) {
        $suma = $suma + $p1;
        $cant = $cant + 1;
    }
    if ($p2 !== "" && is_numeric($p2)) {
        $suma = $suma + $p2;
        $cant = $cant + 1;
    }
    if ($p3 !== "" && is_numeric($p3)) {
        $suma = $suma + $p3;
        $cant = $cant + 1;
    }
    if ($cant == 0) {
        return "Sin precios ingresados";
    }
    $prom = $suma / $cant;
    return "$" . $prom;
}

$pd1 = "";
$pd2 = "";
$pd3 = "";
$tec1 = "";
$tec2 = "";
$tec3 = "";
$mou1 = "";
$mou2 = "";
$mou3 = "";

$error = "";
$mostrar = false;

if (isset($_POST["calcular"])) {
    $pd1 = isset($_POST["pd1"]) ? trim($_POST["pd1"]) : "";
    $pd2 = isset($_POST["pd2"]) ? trim($_POST["pd2"]) : "";
    $pd3 = isset($_POST["pd3"]) ? trim($_POST["pd3"]) : "";
    $tec1 = isset($_POST["tec1"]) ? trim($_POST["tec1"]) : "";
    $tec2 = isset($_POST["tec2"]) ? trim($_POST["tec2"]) : "";
    $tec3 = isset($_POST["tec3"]) ? trim($_POST["tec3"]) : "";
    $mou1 = isset($_POST["mou1"]) ? trim($_POST["mou1"]) : "";
    $mou2 = isset($_POST["mou2"]) ? trim($_POST["mou2"]) : "";
    $mou3 = isset($_POST["mou3"]) ? trim($_POST["mou3"]) : "";

    $error = $error . validarPrecio($pd1, "Pen Drive Tienda 1");
    $error = $error . validarPrecio($pd2, "Pen Drive Tienda 2");
    $error = $error . validarPrecio($pd3, "Pen Drive Tienda 3");
    $error = $error . validarPrecio($tec1, "Teclado Tienda 1");
    $error = $error . validarPrecio($tec2, "Teclado Tienda 2");
    $error = $error . validarPrecio($tec3, "Teclado Tienda 3");
    $error = $error . validarPrecio($mou1, "Mouse Tienda 1");
    $error = $error . validarPrecio($mou2, "Mouse Tienda 2");
    $error = $error . validarPrecio($mou3, "Mouse Tienda 3");

    if ($error == "") {
        $mostrar = true;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Comparador de Precios - TecnoArte</title>
</head>
<body>
  <h2>Comparador de Precios (Pen Drive, Teclado y Mouse)</h2>
  <p>Ingrese opcionalmente los precios en Tienda 1, Tienda 2 y Tienda 3 para calcular el promedio de cada producto.</p>

  <?php
  if ($error != "") {
      echo "<p><b>Errores encontrados:</b><br>" . $error . "</p>";
  }
  ?>

  <form method="post" action="comparador.php">
    <table border="1" cellpadding="6" cellspacing="0">
      <tr>
        <th>Producto</th>
        <th>Tienda 1</th>
        <th>Tienda 2</th>
        <th>Tienda 3</th>
      </tr>
      <tr>
        <td><b>Pen Drive</b></td>
        <td><input type="text" name="pd1" value="<?php echo $pd1; ?>"></td>
        <td><input type="text" name="pd2" value="<?php echo $pd2; ?>"></td>
        <td><input type="text" name="pd3" value="<?php echo $pd3; ?>"></td>
      </tr>
      <tr>
        <td><b>Teclado</b></td>
        <td><input type="text" name="tec1" value="<?php echo $tec1; ?>"></td>
        <td><input type="text" name="tec2" value="<?php echo $tec2; ?>"></td>
        <td><input type="text" name="tec3" value="<?php echo $tec3; ?>"></td>
      </tr>
      <tr>
        <td><b>Mouse</b></td>
        <td><input type="text" name="mou1" value="<?php echo $mou1; ?>"></td>
        <td><input type="text" name="mou2" value="<?php echo $mou2; ?>"></td>
        <td><input type="text" name="mou3" value="<?php echo $mou3; ?>"></td>
      </tr>
      <tr>
        <td colspan="4" align="center">
          <input type="submit" name="calcular" value="Calcular Promedios">
          <input type="reset" value="Limpiar">
        </td>
      </tr>
    </table>
  </form>

  <?php
  if ($mostrar) {
  ?>
    <h3>Promedios Obtenidos</h3>
    <table border="1" cellpadding="6" cellspacing="0">
      <tr>
        <th>Producto</th>
        <th>Promedio</th>
      </tr>
      <tr>
        <td>Pen Drive</td>
        <td><b><?php echo calcularPromedio($pd1, $pd2, $pd3); ?></b></td>
      </tr>
      <tr>
        <td>Teclado</td>
        <td><b><?php echo calcularPromedio($tec1, $tec2, $tec3); ?></b></td>
      </tr>
      <tr>
        <td>Mouse</td>
        <td><b><?php echo calcularPromedio($mou1, $mou2, $mou3); ?></b></td>
      </tr>
    </table>
  <?php
  }
  ?>
</body>
</html>
