<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Pedidos y Envio - TecnoArte</title>
</head>
<body>
  <h2>Pedido de Envio y Combo Mega Cuarto Osvaldo Ramirez (Metodo GET)</h2>
  <p>Los datos ingresados se envian mediante la URL hacia <b>recibe_pedido.php</b>.</p>

  <form action="recibe_pedido.php" method="get">
    <table border="1" cellpadding="6" cellspacing="0">
      <tr>
        <th colspan="2">Datos Personales y Envio</th>
      </tr>
      <tr>
        <td><label for="nombre">Nombre:</label></td>
        <td><input type="text" id="nombre" name="nombre"></td>
      </tr>
      <tr>
        <td><label for="direccion">Direccion:</label></td>
        <td><input type="text" id="direccion" name="direccion"></td>
      </tr>
      <tr>
        <td><label for="email">Email:</label></td>
        <td><input type="text" id="email" name="email"></td>
      </tr>
      <tr>
        <td>Genero:</td>
        <td>
          <input type="radio" name="genero" value="Varon" checked> Varon
          <input type="radio" name="genero" value="Mujer"> Mujer
        </td>
      </tr>
      <tr>
        <td><label for="envio">Forma de envio:</label></td>
        <td>
          <select id="envio" name="envio">
            <option value="Normal">Normal</option>
            <option value="Por avion">Por avion</option>
            <option value="Urgente">Urgente</option>
          </select>
        </td>
      </tr>
      <tr>
        <td>Factura:</td>
        <td><input type="checkbox" name="factura" value="Si"> Desea recibir factura?</td>
      </tr>
      <tr>
        <th colspan="2">Combo Mega Cuarto Osvaldo Ramirez</th>
      </tr>
      <tr>
        <td>Tamano de papas y gaseosa:</td>
        <td>
          <input type="radio" name="tamanio" value="Chica"> Chica
          <input type="radio" name="tamanio" value="Mediana" checked> Mediana
          <input type="radio" name="tamanio" value="Grande"> Grande
        </td>
      </tr>
      <tr>
        <td><label for="gaseosa">Tipo de gaseosa:</label></td>
        <td>
          <select id="gaseosa" name="gaseosa">
            <option value="Jamaica">Jamaica</option>
            <option value="Limon">Limon</option>
            <option value="Tamarindo">Tamarindo</option>
          </select>
        </td>
      </tr>
      <tr>
        <td>Aderezos e ingredientes:</td>
        <td>
          <input type="checkbox" name="ketchup" value="Si"> Ketchup
          <input type="checkbox" name="mostaza" value="Si"> Mostaza
          <input type="checkbox" name="cebolla" value="Si"> Cebolla
          <input type="checkbox" name="queso" value="Si"> Queso
          <input type="checkbox" name="lechuga" value="Si"> Lechuga
          <input type="checkbox" name="tomate" value="Si"> Tomate
        </td>
      </tr>
      <tr>
        <td colspan="2" align="center">
          <input type="submit" name="enviar" value="Enviar Pedido">
          <input type="reset" value="Limpiar">
        </td>
      </tr>
    </table>
  </form>
</body>
</html>
