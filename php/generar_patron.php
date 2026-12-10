<?php
$valido = true;

if (!isset($_GET["x1"]) || $_GET["x1"] === "" || !is_numeric($_GET["x1"])) {
    $valido = false;
}
if (!isset($_GET["y1"]) || $_GET["y1"] === "" || !is_numeric($_GET["y1"])) {
    $valido = false;
}
if (!isset($_GET["x2"]) || $_GET["x2"] === "" || !is_numeric($_GET["x2"])) {
    $valido = false;
}
if (!isset($_GET["y2"]) || $_GET["y2"] === "" || !is_numeric($_GET["y2"])) {
    $valido = false;
}
if (!isset($_GET["dx1"]) || $_GET["dx1"] === "" || !is_numeric($_GET["dx1"])) {
    $valido = false;
}
if (!isset($_GET["dy1"]) || $_GET["dy1"] === "" || !is_numeric($_GET["dy1"])) {
    $valido = false;
}
if (!isset($_GET["dx2"]) || $_GET["dx2"] === "" || !is_numeric($_GET["dx2"])) {
    $valido = false;
}
if (!isset($_GET["dy2"]) || $_GET["dy2"] === "" || !is_numeric($_GET["dy2"])) {
    $valido = false;
}
if (!isset($_GET["cantidad"]) || $_GET["cantidad"] === "" || !is_numeric($_GET["cantidad"])) {
    $valido = false;
}

$imagen = imageCreate(420, 420);
$colorBG = imageColorAllocate($imagen, 245, 245, 245);
$colorBorde = imageColorAllocate($imagen, 150, 150, 150);
$colorInicial = imageColorAllocate($imagen, 220, 0, 0);
$colorLinea = imageColorAllocate($imagen, 0, 80, 200);
$colorCruce = imageColorAllocate($imagen, 0, 150, 80);
$colorTXT = imageColorAllocate($imagen, 0, 0, 0);

imageline($imagen, 0, 0, 419, 0, $colorBorde);
imageline($imagen, 419, 0, 419, 419, $colorBorde);
imageline($imagen, 419, 419, 0, 419, $colorBorde);
imageline($imagen, 0, 419, 0, 0, $colorBorde);

if (!$valido) {
    imagestring($imagen, 4, 70, 195, "Datos de coordenadas invalidos", $colorInicial);
} else {
    $x1 = intval($_GET["x1"]);
    $y1 = intval($_GET["y1"]);
    $x2 = intval($_GET["x2"]);
    $y2 = intval($_GET["y2"]);
    $dx1 = intval($_GET["dx1"]);
    $dy1 = intval($_GET["dy1"]);
    $dx2 = intval($_GET["dx2"]);
    $dy2 = intval($_GET["dy2"]);
    $cantidad = intval($_GET["cantidad"]);
    $cruzar = isset($_GET["cruzar"]) && $_GET["cruzar"] == "1";

    if ($cantidad < 1) {
        $cantidad = 1;
    }
    if ($cantidad > 100) {
        $cantidad = 100;
    }

    for ($i = 0; $i < $cantidad; $i++) {
        if ($i == 0) {
            imageline($imagen, $x1, $y1, $x2, $y2, $colorInicial);
        } else {
            imageline($imagen, $x1, $y1, $x2, $y2, $colorLinea);
        }
        if ($cruzar) {
            imageline($imagen, $y1, $x1, $y2, $x2, $colorCruce);
        }
        $x1 = $x1 + $dx1;
        $y1 = $y1 + $dy1;
        $x2 = $x2 + $dx2;
        $y2 = $y2 + $dy2;
    }

    imagestring($imagen, 2, 10, 404, "TecnoArte GD - Lineas: " . $cantidad, $colorTXT);
}

imageInterlace($imagen, 1);
header("Content-type: image/png");
imagePNG($imagen);
imagedestroy($imagen);
exit();
