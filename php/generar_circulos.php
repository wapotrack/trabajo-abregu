<?php
function circulo($PMY, $PMX, $imagen, $radio1) {
    $color = ImageColorAllocate($imagen, rand(0, 200), rand(0, 200), rand(0, 200));
    for ($ang = 0; $ang < 1440; $ang++) {
        $x = intval(sin($ang) * $radio1 + $PMX);
        $y = intval(cos($ang) * $radio1 + $PMY);
        imageline($imagen, $x, $y, $x, $y, $color);
    }
}

function rombo($PMY, $PMX, $imagen, $radio1) {
    $color = ImageColorAllocate($imagen, rand(0, 200), rand(0, 200), rand(0, 200));
    $arribaX = $PMX;              $arribaY = $PMY - $radio1;
    $derechaX = $PMX + $radio1;   $derechaY = $PMY;
    $abajoX = $PMX;               $abajoY = $PMY + $radio1;
    $izquierdaX = $PMX - $radio1; $izquierdaY = $PMY;

    imageline($imagen, $arribaX, $arribaY, $derechaX, $derechaY, $color);
    imageline($imagen, $derechaX, $derechaY, $abajoX, $abajoY, $color);
    imageline($imagen, $abajoX, $abajoY, $izquierdaX, $izquierdaY, $color);
    imageline($imagen, $izquierdaX, $izquierdaY, $arribaX, $arribaY, $color);
}

function triangulo($PMY, $PMX, $imagen, $radio1) {
    $color = ImageColorAllocate($imagen, rand(0, 200), rand(0, 200), rand(0, 200));
    $x1 = $PMX;
    $y1 = $PMY - $radio1;
    $x2 = intval($PMX + $radio1 * cos(deg2rad(30)));
    $y2 = intval($PMY + $radio1 * sin(deg2rad(30)));
    $x3 = intval($PMX - $radio1 * cos(deg2rad(30)));
    $y3 = intval($PMY + $radio1 * sin(deg2rad(30)));

    imageline($imagen, $x1, $y1, $x2, $y2, $color);
    imageline($imagen, $x2, $y2, $x3, $y3, $color);
    imageline($imagen, $x3, $y3, $x1, $y1, $color);
}

$cx = 210;
if (isset($_GET["cx"]) && is_numeric($_GET["cx"])) {
    $cx = intval($_GET["cx"]);
}

$cy = 210;
if (isset($_GET["cy"]) && is_numeric($_GET["cy"])) {
    $cy = intval($_GET["cy"]);
}

$radio = 30;
if (isset($_GET["radio"]) && is_numeric($_GET["radio"])) {
    $radio = intval($_GET["radio"]);
}

$cantidad = 8;
if (isset($_GET["cantidad"]) && is_numeric($_GET["cantidad"])) {
    $cantidad = intval($_GET["cantidad"]);
}

$paso = 18;
if (isset($_GET["paso"]) && is_numeric($_GET["paso"])) {
    $paso = intval($_GET["paso"]);
}

$figura = isset($_GET["figura"]) ? $_GET["figura"] : "circulo";

if ($radio < 5) {
    $radio = 5;
}
if ($cantidad < 1) {
    $cantidad = 1;
}
if ($cantidad > 25) {
    $cantidad = 25;
}
if ($paso < 2) {
    $paso = 2;
}

$imagen = imageCreate(420, 420);
$colorBG = imageColorAllocate($imagen, 255, 255, 255);
$colorEje = imageColorAllocate($imagen, 200, 200, 200);
$colorTXT = imageColorAllocate($imagen, 0, 0, 0);

imageline($imagen, 0, $cy, 420, $cy, $colorEje);
imageline($imagen, $cx, 0, $cx, 420, $colorEje);

for ($i = 0; $i < $cantidad; $i++) {
    $radioActual = $radio + ($i * $paso);

    if ($figura == "rombo") {
        rombo($cy, $cx, $imagen, $radioActual);
    } elseif ($figura == "triangulo") {
        triangulo($cy, $cx, $imagen, $radioActual);
    } elseif ($figura == "todas") {
        circulo($cy, $cx, $imagen, $radioActual);
        rombo($cy, $cx, $imagen, $radioActual);
        triangulo($cy, $cx, $imagen, $radioActual);
    } else {
        circulo($cy, $cx, $imagen, $radioActual);
    }
}

imagestring($imagen, 2, 10, 404, "Centro (" . $cx . "," . $cy . ") - Figura: " . $figura . " (" . $cantidad . ")", $colorTXT);

imageInterlace($imagen, 1);
header("Content-type: image/png");
imagePNG($imagen);
imagedestroy($imagen);
exit();
