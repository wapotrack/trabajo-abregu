<?php
$nombre = isset($_GET["nombre"]) ? trim($_GET["nombre"]) : "";
$direccion = isset($_GET["direccion"]) ? trim($_GET["direccion"]) : "";
$email = isset($_GET["email"]) ? trim($_GET["email"]) : "";
$genero = isset($_GET["genero"]) ? trim($_GET["genero"]) : "No especificado";
$envio = isset($_GET["envio"]) ? trim($_GET["envio"]) : "Normal";
$factura = isset($_GET["factura"]) ? "Si" : "No";
$tamanio = isset($_GET["tamanio"]) ? trim($_GET["tamanio"]) : "Mediana";
$gaseosa = isset($_GET["gaseosa"]) ? trim($_GET["gaseosa"]) : "Limon";

$aderezos = "";
if (isset($_GET["ketchup"])) {
    $aderezos = $aderezos . "Ketchup ";
}
if (isset($_GET["mostaza"])) {
    $aderezos = $aderezos . "Mostaza ";
}
if (isset($_GET["cebolla"])) {
    $aderezos = $aderezos . "Cebolla ";
}
if (isset($_GET["queso"])) {
    $aderezos = $aderezos . "Queso ";
}
if (isset($_GET["lechuga"])) {
    $aderezos = $aderezos . "Lechuga ";
}
if (isset($_GET["tomate"])) {
    $aderezos = $aderezos . "Tomate ";
}
if ($aderezos == "") {
    $aderezos = "Ninguno";
}

$error = "";
if (empty($nombre)) {
    $error = $error . "El nombre es obligatorio.<br>";
}
if (empty($direccion)) {
    $error = $error . "La direccion es obligatoria.<br>";
}
if (empty($email) || !preg_match("/@/", $email) || !preg_match("/\./", $email)) {
    $error = $error . "El email ingresado no es valido.<br>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Datos del Pedido - TecnoArte</title>
</head>
<body>
  <h2>Datos Recibidos por Metodo GET</h2>

  <?php
  if ($error != "") {
      echo "<p><b>Faltan datos obligatorios:</b><br>" . $error . "</p>";
  } else {
  ?>
    <table border="1" cellpadding="6" cellspacing="0">
      <tr>
        <th>Campo</th>
        <th>Dato Ingresado</th>
      </tr>
      <tr><td>Nombre</td><td><?php echo $nombre; ?></td></tr>
      <tr><td>Direccion</td><td><?php echo $direccion; ?></td></tr>
      <tr><td>Email</td><td><?php echo $email; ?></td></tr>
      <tr><td>Genero</td><td><?php echo $genero; ?></td></tr>
      <tr><td>Forma de envio</td><td><?php echo $envio; ?></td></tr>
      <tr><td>Desea recibir factura?</td><td><?php echo $factura; ?></td></tr>
      <tr><td>Combo</td><td>Mega Cuarto Osvaldo Ramirez - Tamano <?php echo $tamanio; ?></td></tr>
      <tr><td>Gaseosa</td><td><?php echo $gaseosa; ?></td></tr>
      <tr><td>Aderezos e ingredientes</td><td><?php echo $aderezos; ?></td></tr>
    </table>
  <?php
  }
  ?>

  <p><a href="pedidos.php">Volver al Formulario de Pedidos</a></p>
</body>
</html>
