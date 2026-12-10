<?php
function circulo($PMY, $PMX, $imagen, $radio1) {
    $color = ImageColorAllocate($imagen, rand(0, 200), rand(0, 200), rand(0, 200));
    for ($ang = 0; $ang < 1440; $ang++) {
        $x = intval(sin($ang) * $radio1 + $PMX);
        $y = intval(cos($ang) * $radio1 + $PMY);
        imageline($imagen, $x, $y, $x, $y, $color);
    }
}

$nombre = "Alumno TecnoArte";
if (isset($_GET["nombre"]) && trim($_GET["nombre"]) != "") {
    $nombre = trim($_GET["nombre"]);
}

$dni = "45123456";
if (isset($_GET["dni"]) && trim($_GET["dni"]) != "") {
    $dni = trim($_GET["dni"]);
}

$curso = "PHP";
if (isset($_GET["curso"]) && trim($_GET["curso"]) != "") {
    $curso = trim($_GET["curso"]);
}

$fecha = date("d/m/Y");

$imagen = imageCreate(460, 220);
$colorBG = imageColorAllocate($imagen, 240, 240, 240);
$colorBarra = imageColorAllocate($imagen, 30, 50, 90);
$colorAcento = imageColorAllocate($imagen, 0, 100, 200);
$colorBlanco = imageColorAllocate($imagen, 255, 255, 255);
$colorTXT = imageColorAllocate($imagen, 0, 0, 0);

for ($y = 0; $y < 45; $y++) {
    imageline($imagen, 0, $y, 460, $y, $colorBarra);
}

for ($x = 0; $x < 34; $x++) {
    imageline($imagen, $x, 45, $x, 220, $colorAcento);
}

imageline($imagen, 0, 0, 459, 0, $colorBarra);
imageline($imagen, 459, 0, 459, 219, $colorBarra);
imageline($imagen, 459, 219, 0, 219, $colorBarra);
imageline($imagen, 0, 219, 0, 0, $colorBarra);

imagestring($imagen, 5, 50, 14, "TECNOARTE - CREDENCIAL", $colorBlanco);
imagestringup($imagen, 3, 10, 195, "ACADEMIA DIGITAL", $colorBlanco);

imagestring($imagen, 4, 52, 70, "Alumno: " . $nombre, $colorTXT);
imagestring($imagen, 4, 52, 102, "DNI: " . $dni, $colorTXT);
imagestring($imagen, 4, 52, 134, "Curso: " . $curso, $colorAcento);
imagestring($imagen, 3, 52, 172, "Fecha: " . $fecha, $colorTXT);

circulo(135, 385, $imagen, 40);
circulo(135, 385, $imagen, 26);
circulo(135, 385, $imagen, 12);

imageInterlace($imagen, 1);
header("Content-type: image/png");
imagePNG($imagen);
imagedestroy($imagen);
exit();
