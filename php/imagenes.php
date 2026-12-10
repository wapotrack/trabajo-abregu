<?php
$errorPatron = "";
$x1 = isset($_GET["x1"]) ? trim($_GET["x1"]) : "20";
$y1 = isset($_GET["y1"]) ? trim($_GET["y1"]) : "20";
$x2 = isset($_GET["x2"]) ? trim($_GET["x2"]) : "20";
$y2 = isset($_GET["y2"]) ? trim($_GET["y2"]) : "400";
$dx1 = isset($_GET["dx1"]) ? trim($_GET["dx1"]) : "0";
$dy1 = isset($_GET["dy1"]) ? trim($_GET["dy1"]) : "15";
$dx2 = isset($_GET["dx2"]) ? trim($_GET["dx2"]) : "15";
$dy2 = isset($_GET["dy2"]) ? trim($_GET["dy2"]) : "0";
$cantidad = isset($_GET["cantidad"]) ? trim($_GET["cantidad"]) : "26";
$cruzar = isset($_GET["cruzar"]) ? "1" : "0";

if (isset($_GET["patron"])) {
    $p = $_GET["patron"];
    $cruzar = "0";
    if ($p == "parabola") {
        $x1 = "20"; $y1 = "20"; $x2 = "20"; $y2 = "400";
        $dx1 = "0"; $dy1 = "15"; $dx2 = "15"; $dy2 = "0"; $cantidad = "26";
    } elseif ($p == "abanico") {
        $x1 = "20"; $y1 = "20"; $x2 = "400"; $y2 = "20";
        $dx1 = "0"; $dy1 = "0"; $dx2 = "0"; $dy2 = "15"; $cantidad = "26";
    } elseif ($p == "rejilla") {
        $x1 = "20"; $y1 = "20"; $x2 = "400"; $y2 = "20";
        $dx1 = "0"; $dy1 = "20"; $dx2 = "0"; $dy2 = "20"; $cantidad = "20"; $cruzar = "1";
    } elseif ($p == "reloj") {
        $x1 = "20"; $y1 = "20"; $x2 = "400"; $y2 = "400";
        $dx1 = "15"; $dy1 = "0"; $dx2 = "-15"; $dy2 = "0"; $cantidad = "26";
    } elseif ($p == "piramide") {
        $x1 = "210"; $y1 = "20"; $x2 = "20"; $y2 = "400";
        $dx1 = "0"; $dy1 = "0"; $dx2 = "15"; $dy2 = "0"; $cantidad = "26";
    } elseif ($p == "abanico_inv") {
        $x1 = "210"; $y1 = "400"; $x2 = "20"; $y2 = "20";
        $dx1 = "0"; $dy1 = "0"; $dx2 = "15"; $dy2 = "0"; $cantidad = "26";
    } elseif ($p == "curva_sup") {
        $x1 = "20"; $y1 = "20"; $x2 = "400"; $y2 = "20";
        $dx1 = "0"; $dy1 = "15"; $dx2 = "-15"; $dy2 = "0"; $cantidad = "26";
    } elseif ($p == "curva_inf") {
        $x1 = "20"; $y1 = "400"; $x2 = "400"; $y2 = "400";
        $dx1 = "0"; $dy1 = "-15"; $dx2 = "-15"; $dy2 = "0"; $cantidad = "26";
    }
}

$patronValido = true;

if (isset($_GET["enviar_patron"])) {
    if ($x1 === "" || !is_numeric($x1)) {
        $errorPatron = $errorPatron . "Coordenada X1 invalida.<br>";
    }
    if ($y1 === "" || !is_numeric($y1)) {
        $errorPatron = $errorPatron . "Coordenada Y1 invalida.<br>";
    }
    if ($x2 === "" || !is_numeric($x2)) {
        $errorPatron = $errorPatron . "Coordenada X2 invalida.<br>";
    }
    if ($y2 === "" || !is_numeric($y2)) {
        $errorPatron = $errorPatron . "Coordenada Y2 invalida.<br>";
    }
    if ($dx1 === "" || !is_numeric($dx1)) {
        $errorPatron = $errorPatron . "Desplazamiento X1 invalido.<br>";
    }
    if ($dy1 === "" || !is_numeric($dy1)) {
        $errorPatron = $errorPatron . "Desplazamiento Y1 invalido.<br>";
    }
    if ($dx2 === "" || !is_numeric($dx2)) {
        $errorPatron = $errorPatron . "Desplazamiento X2 invalido.<br>";
    }
    if ($dy2 === "" || !is_numeric($dy2)) {
        $errorPatron = $errorPatron . "Desplazamiento Y2 invalido.<br>";
    }
    if ($cantidad === "" || !is_numeric($cantidad)) {
        $errorPatron = $errorPatron . "Cantidad de lineas invalida.<br>";
    }

    if ($errorPatron == "") {
        if ($x1 < 0 || $x1 > 420 || $y1 < 0 || $y1 > 420 || $x2 < 0 || $x2 > 420 || $y2 < 0 || $y2 > 420) {
            $errorPatron = $errorPatron . "Las coordenadas X1, Y1, X2 y Y2 deben estar entre 0 y 420.<br>";
        }
        if ($cantidad < 1 || $cantidad > 100) {
            $errorPatron = $errorPatron . "La cantidad de lineas debe estar entre 1 y 100.<br>";
        }
    }

    if ($errorPatron != "") {
        $patronValido = false;
    }
}

$cx = isset($_GET["cx"]) && is_numeric($_GET["cx"]) ? intval($_GET["cx"]) : 210;
$cy = isset($_GET["cy"]) && is_numeric($_GET["cy"]) ? intval($_GET["cy"]) : 210;
$radio = isset($_GET["radio"]) && is_numeric($_GET["radio"]) ? intval($_GET["radio"]) : 25;
$cantCirculos = isset($_GET["cant_circulos"]) && is_numeric($_GET["cant_circulos"]) ? intval($_GET["cant_circulos"]) : 8;
$paso = isset($_GET["paso"]) && is_numeric($_GET["paso"]) ? intval($_GET["paso"]) : 18;
$figura = isset($_GET["figura"]) ? $_GET["figura"] : "circulo";

$credNombre = isset($_GET["cred_nombre"]) && trim($_GET["cred_nombre"]) != "" ? trim($_GET["cred_nombre"]) : "Lucas Fernandez";
$credDni = isset($_GET["cred_dni"]) && trim($_GET["cred_dni"]) != "" ? trim($_GET["cred_dni"]) : "45123456";
$credCurso = isset($_GET["cred_curso"]) && trim($_GET["cred_curso"]) != "" ? trim($_GET["cred_curso"]) : "PHP";

if (isset($_GET["id_alumno"]) && is_numeric($_GET["id_alumno"])) {
    include("conexion.php");
    $idBuscar = intval($_GET["id_alumno"]);
    $res = mysqli_query($conexion, "SELECT * FROM alumnos WHERE id_alumno=$idBuscar");
    if ($fila = mysqli_fetch_array($res)) {
        $credNombre = $fila["nombre"];
        $credDni = $fila["dni"];
        $credCurso = $fila["curso"];
    }
    mysqli_close($conexion);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Imagenes Dinamicas GD - TecnoArte</title>
</head>
<body>
  <h2>Taller de Imagenes Dinamicas con PHP GD</h2>
  <p>Recordar habilitar <b>extension=gd</b> en php.ini desde XAMPP para visualizar los graficos PNG.</p>

  <hr>

  <h3>1. Generador de Patrones de Lineas</h3>
  <p>
    <b>Patrones de ejemplo:</b>
    <a href="imagenes.php?patron=parabola">Parabola</a> |
    <a href="imagenes.php?patron=abanico">Abanico</a> |
    <a href="imagenes.php?patron=rejilla">Rejilla</a> |
    <a href="imagenes.php?patron=reloj">Reloj de Arena</a> |
    <a href="imagenes.php?patron=piramide">Piramide</a> |
    <a href="imagenes.php?patron=abanico_inv">Abanico Invertido</a> |
    <a href="imagenes.php?patron=curva_sup">Curva Superior</a> |
    <a href="imagenes.php?patron=curva_inf">Curva Inferior</a>
  </p>

  <?php
  if ($errorPatron != "") {
      echo "<p><b>Errores en coordenadas:</b><br>" . $errorPatron . "</p>";
  }
  ?>

  <form method="get" action="imagenes.php">
    <table border="1" cellpadding="6" cellspacing="0">
      <tr>
        <td>Coordenada inicial X1:</td>
        <td><input type="text" name="x1" value="<?php echo $x1; ?>"></td>
        <td>Desplazamiento en X1:</td>
        <td><input type="text" name="dx1" value="<?php echo $dx1; ?>"></td>
      </tr>
      <tr>
        <td>Coordenada inicial Y1:</td>
        <td><input type="text" name="y1" value="<?php echo $y1; ?>"></td>
        <td>Desplazamiento en Y1:</td>
        <td><input type="text" name="dy1" value="<?php echo $dy1; ?>"></td>
      </tr>
      <tr>
        <td>Coordenada final X2:</td>
        <td><input type="text" name="x2" value="<?php echo $x2; ?>"></td>
        <td>Desplazamiento en X2:</td>
        <td><input type="text" name="dx2" value="<?php echo $dx2; ?>"></td>
      </tr>
      <tr>
        <td>Coordenada final Y2:</td>
        <td><input type="text" name="y2" value="<?php echo $y2; ?>"></td>
        <td>Desplazamiento en Y2:</td>
        <td><input type="text" name="dy2" value="<?php echo $dy2; ?>"></td>
      </tr>
      <tr>
        <td>Cantidad de lineas (1 a 100):</td>
        <td><input type="text" name="cantidad" value="<?php echo $cantidad; ?>"></td>
        <td>Cruce de rejilla:</td>
        <td><input type="checkbox" name="cruzar" value="1" <?php if ($cruzar == "1") echo "checked"; ?>> Activar cruce</td>
      </tr>
      <tr>
        <td colspan="4" align="center">
          <input type="submit" name="enviar_patron" value="Dibujar Patron">
        </td>
      </tr>
    </table>
  </form>

  <?php
  if ($patronValido) {
      echo '<p><img border="1" alt="Patron de lineas GD" src="generar_patron.php?x1=' . $x1 . '&y1=' . $y1 . '&x2=' . $x2 . '&y2=' . $y2 . '&dx1=' . $dx1 . '&dy1=' . $dy1 . '&dx2=' . $dx2 . '&dy2=' . $dy2 . '&cantidad=' . $cantidad . '&cruzar=' . $cruzar . '"></p>';
  }
  ?>

  <hr>

  <h3>2. Figuras Geometricas Concentricas (Circulos, Rombos y Triangulos)</h3>
  <form method="get" action="imagenes.php">
    <table border="1" cellpadding="6" cellspacing="0">
      <tr>
        <td>Centro X:</td>
        <td><input type="text" name="cx" value="<?php echo $cx; ?>"></td>
        <td>Centro Y:</td>
        <td><input type="text" name="cy" value="<?php echo $cy; ?>"></td>
      </tr>
      <tr>
        <td>Radio inicial:</td>
        <td><input type="text" name="radio" value="<?php echo $radio; ?>"></td>
        <td>Cantidad de figuras:</td>
        <td><input type="text" name="cant_circulos" value="<?php echo $cantCirculos; ?>"></td>
      </tr>
      <tr>
        <td>Incremento de radio:</td>
        <td><input type="text" name="paso" value="<?php echo $paso; ?>"></td>
        <td>Figura:</td>
        <td>
          <label><input type="radio" name="figura" value="circulo" <?php if ($figura == "circulo") echo "checked"; ?>> Circulos</label>
          <label><input type="radio" name="figura" value="rombo" <?php if ($figura == "rombo") echo "checked"; ?>> Rombos</label>
          <label><input type="radio" name="figura" value="triangulo" <?php if ($figura == "triangulo") echo "checked"; ?>> Triangulos</label>
          <label><input type="radio" name="figura" value="todas" <?php if ($figura == "todas") echo "checked"; ?>> Combinado</label>
        </td>
      </tr>
      <tr>
        <td colspan="4" align="center"><input type="submit" value="Generar Figuras"></td>
      </tr>
    </table>
  </form>

  <p><img border="1" alt="Figuras GD" src="generar_circulos.php?cx=<?php echo $cx; ?>&cy=<?php echo $cy; ?>&radio=<?php echo $radio; ?>&cantidad=<?php echo $cantCirculos; ?>&paso=<?php echo $paso; ?>&figura=<?php echo $figura; ?>"></p>

  <hr>

  <h3>3. Credencial PNG del Alumno (imagestring y imagestringup)</h3>
  <form method="get" action="imagenes.php">
    <table border="1" cellpadding="6" cellspacing="0">
      <tr>
        <td>Nombre:</td>
        <td><input type="text" name="cred_nombre" value="<?php echo $credNombre; ?>"></td>
      </tr>
      <tr>
        <td>DNI:</td>
        <td><input type="text" name="cred_dni" maxlength="8" value="<?php echo $credDni; ?>"></td>
      </tr>
      <tr>
        <td>Curso:</td>
        <td>
          <select name="cred_curso">
            <option value="HTML" <?php if ($credCurso == "HTML") echo "selected"; ?>>HTML</option>
            <option value="Python" <?php if ($credCurso == "Python") echo "selected"; ?>>Python</option>
            <option value="PHP" <?php if ($credCurso == "PHP") echo "selected"; ?>>PHP</option>
            <option value="Diseno GD" <?php if ($credCurso == "Diseno GD") echo "selected"; ?>>Diseno GD</option>
          </select>
        </td>
      </tr>
      <tr>
        <td colspan="2" align="center"><input type="submit" value="Generar Credencial"></td>
      </tr>
    </table>
  </form>

  <p><img border="1" alt="Credencial PNG" src="generar_credencial.php?nombre=<?php echo $credNombre; ?>&dni=<?php echo $credDni; ?>&curso=<?php echo $credCurso; ?>"></p>
</body>
</html>
