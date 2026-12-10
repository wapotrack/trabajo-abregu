<?php
include("funciones.php");

function obtenerSigno($dia, $mes) {
    if (($mes == 3 && $dia >= 21) || ($mes == 4 && $dia <= 19)) {
        return "Aries";
    } elseif (($mes == 4 && $dia >= 20) || ($mes == 5 && $dia <= 20)) {
        return "Tauro";
    } elseif (($mes == 5 && $dia >= 21) || ($mes == 6 && $dia <= 20)) {
        return "Geminis";
    } elseif (($mes == 6 && $dia >= 21) || ($mes == 7 && $dia <= 22)) {
        return "Cancer";
    } elseif (($mes == 7 && $dia >= 23) || ($mes == 8 && $dia <= 22)) {
        return "Leo";
    } elseif (($mes == 8 && $dia >= 23) || ($mes == 9 && $dia <= 22)) {
        return "Virgo";
    } elseif (($mes == 9 && $dia >= 23) || ($mes == 10 && $dia <= 22)) {
        return "Libra";
    } elseif (($mes == 10 && $dia >= 23) || ($mes == 11 && $dia <= 21)) {
        return "Escorpio";
    } elseif (($mes == 11 && $dia >= 22) || ($mes == 12 && $dia <= 21)) {
        return "Sagitario";
    } elseif (($mes == 12 && $dia >= 22) || ($mes == 1 && $dia <= 19)) {
        return "Capricornio";
    } elseif (($mes == 1 && $dia >= 20) || ($mes == 2 && $dia <= 18)) {
        return "Acuario";
    } else {
        return "Piscis";
    }
}

$resultadoFecha = "";
$errorFecha = "";
$diaSel = "";
$mesSel = "1";
$anioSel = date("Y");

if (isset($_POST["calcular_fecha"])) {
    $diaSel = isset($_POST["dia"]) ? trim($_POST["dia"]) : "";
    $mesSel = isset($_POST["mes"]) ? trim($_POST["mes"]) : "";
    $anioSel = isset($_POST["anio"]) ? trim($_POST["anio"]) : "";

    if (empty($diaSel) || empty($mesSel) || empty($anioSel)) {
        $errorFecha = "Complete el dia, el mes y el ano.";
    } elseif (!is_numeric($diaSel) || !is_numeric($mesSel) || !is_numeric($anioSel)) {
        $errorFecha = "Dia, mes y ano deben ser numericos.";
    } else {
        $diaNum = intval($diaSel);
        $mesNum = intval($mesSel);
        $anioNum = intval($anioSel);

        if ($diaNum < 1 || $diaNum > 31 || $mesNum < 1 || $mesNum > 12 || $anioNum < 1900) {
            $errorFecha = "Ingrese una fecha valida.";
        } elseif ($mesNum == 2 && $diaNum > 29) {
            $errorFecha = "Febrero no puede tener mas de 29 dias.";
        } elseif (($mesNum == 4 || $mesNum == 6 || $mesNum == 9 || $mesNum == 11) && $diaNum > 30) {
            $errorFecha = "El mes elegido tiene como maximo 30 dias.";
        } else {
            $tsObjetivo = strtotime($anioNum . "-" . $mesNum . "-" . $diaNum . " 00:00:00");
            $tsAhora = strtotime(date("Y-m-d H:i:s"));
            $diferencia = $tsObjetivo - $tsAhora;

            if ($diferencia >= 0) {
                $diasDif = intval($diferencia / 86400);
                $resultadoFecha = "Fecha elegida: " . $diaNum . " de " . nombreMes($mesNum) . " de " . $anioNum . ". Faltan " . $diferencia . " segundos (" . $diasDif . " dias) hasta esa fecha.";
            } else {
                $segPasados = $diferencia * -1;
                $diasDif = intval($segPasados / 86400);
                $resultadoFecha = "Fecha elegida: " . $diaNum . " de " . nombreMes($mesNum) . " de " . $anioNum . ". Pasaron " . $segPasados . " segundos (" . $diasDif . " dias) desde esa fecha.";
            }
        }
    }
}

$mostrarNac = false;
$errorNac = "";
$fechaNac = "";
$fechaTexto = "";
$edad = 0;
$signo = "";
$diasVida = 0;
$segundosVida = 0;

if (isset($_POST["calcular_nac"])) {
    $fechaNac = isset($_POST["fecha_nac"]) ? trim($_POST["fecha_nac"]) : "";

    if (empty($fechaNac)) {
        $errorNac = "Seleccione su fecha de nacimiento.";
    } else {
        $tsNac = strtotime($fechaNac . " 00:00:00");
        $tsAhora = strtotime(date("Y-m-d H:i:s"));

        if ($tsNac > $tsAhora) {
            $errorNac = "La fecha de nacimiento no puede ser futura.";
        } else {
            $diaNac = intval(date("j", $tsNac));
            $mesNac = intval(date("n", $tsNac));
            $anioNac = intval(date("Y", $tsNac));

            $diaHoy = intval(date("j", $tsAhora));
            $mesHoy = intval(date("n", $tsAhora));
            $anioHoy = intval(date("Y", $tsAhora));

            $edad = $anioHoy - $anioNac;
            if ($mesHoy < $mesNac || ($mesHoy == $mesNac && $diaHoy < $diaNac)) {
                $edad = $edad - 1;
            }

            $segundosVida = $tsAhora - $tsNac;
            $diasVida = intval($segundosVida / 86400);
            $signo = obtenerSigno($diaNac, $mesNac);
            $fechaTexto = $diaNac . " de " . nombreMes($mesNac) . " de " . $anioNac;
            $mostrarNac = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Fechas y Zodiaco - TecnoArte</title>
</head>
<body>
  <h2>Calculadora de Fechas, Edad y Signo del Zodiaco</h2>

  <h3>1. Segundos hasta una Fecha</h3>
  <?php
  if ($errorFecha != "") {
      echo "<p><b>" . $errorFecha . "</b></p>";
  }
  if ($resultadoFecha != "") {
      echo "<p><b>" . $resultadoFecha . "</b></p>";
  }
  ?>

  <form method="post" action="fechas.php">
    <table border="1" cellpadding="6" cellspacing="0">
      <tr>
        <td><label for="dia">Dia (1 a 31):</label></td>
        <td><input type="text" id="dia" name="dia" value="<?php echo $diaSel; ?>"></td>
      </tr>
      <tr>
        <td><label for="mes">Mes:</label></td>
        <td>
          <select id="mes" name="mes">
            <?php
            for ($m = 1; $m <= 12; $m++) {
            ?>
              <option value="<?php echo $m; ?>" <?php if (intval($mesSel) == $m) echo "selected"; ?>><?php echo nombreMes($m); ?></option>
            <?php
            }
            ?>
          </select>
        </td>
      </tr>
      <tr>
        <td><label for="anio">Ano:</label></td>
        <td><input type="text" id="anio" name="anio" value="<?php echo $anioSel; ?>"></td>
      </tr>
      <tr>
        <td colspan="2" align="center">
          <input type="submit" name="calcular_fecha" value="Calcular Segundos">
        </td>
      </tr>
    </table>
  </form>

  <hr>

  <h3>2. Edad, Dias, Segundos y Signo del Zodiaco</h3>
  <?php
  if ($errorNac != "") {
      echo "<p><b>" . $errorNac . "</b></p>";
  }
  ?>

  <form method="post" action="fechas.php">
    <table border="1" cellpadding="6" cellspacing="0">
      <tr>
        <td><label for="fecha_nac">Fecha de nacimiento:</label></td>
        <td><input type="date" id="fecha_nac" name="fecha_nac" value="<?php echo $fechaNac; ?>"></td>
      </tr>
      <tr>
        <td colspan="2" align="center">
          <input type="submit" name="calcular_nac" value="Calcular Datos">
        </td>
      </tr>
    </table>
  </form>

  <?php
  if ($mostrarNac) {
  ?>
    <h4>Resultado</h4>
    <table border="1" cellpadding="6" cellspacing="0">
      <tr><td>Fecha de nacimiento</td><td><?php echo $fechaTexto; ?></td></tr>
      <tr><td>Edad</td><td><?php echo $edad; ?> anos</td></tr>
      <tr><td>Signo del zodiaco</td><td><b><?php echo $signo; ?></b></td></tr>
      <tr><td>Dias desde el nacimiento</td><td><?php echo $diasVida; ?> dias</td></tr>
      <tr><td>Segundos desde el nacimiento</td><td><?php echo $segundosVida; ?> segundos</td></tr>
    </table>
  <?php
  }
  ?>
</body>
</html>
