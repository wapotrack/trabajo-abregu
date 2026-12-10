<?php
function contadorVisitas() {
    $archivo = "../archivos/contadorV.txt";

    if (!file_exists($archivo)) {
        file_put_contents($archivo, "0");
    }

    $f = fopen($archivo, "r");
    if ($f) {
        $tam = filesize($archivo);
        if ($tam > 0) {
            $contadorVisitas = fread($f, $tam);
        } else {
            $contadorVisitas = 0;
        }
        fclose($f);
    } else {
        $contadorVisitas = 0;
    }

    $contadorVisitas = intval($contadorVisitas) + 1;

    $f = fopen($archivo, "w");
    if ($f) {
        fwrite($f, $contadorVisitas);
        fclose($f);
    } else {
        return false;
    }

    return $contadorVisitas;
}

function siguienteNumeroRegistro() {
    $archivo = "../archivos/contadorR.txt";

    if (!file_exists($archivo)) {
        file_put_contents($archivo, "0");
    }

    $f = fopen($archivo, "r");
    if ($f) {
        $tam = filesize($archivo);
        if ($tam > 0) {
            $numero = fread($f, $tam);
        } else {
            $numero = 0;
        }
        fclose($f);
    } else {
        $numero = 0;
    }

    $numero = intval($numero) + 1;

    $f = fopen($archivo, "w");
    if ($f) {
        fwrite($f, $numero);
        fclose($f);
    } else {
        return false;
    }

    return $numero;
}

function leerContador($archivo) {
    if (!file_exists($archivo)) {
        return 0;
    }
    $valor = 0;
    $f = fopen($archivo, "r");
    if ($f) {
        $tam = filesize($archivo);
        if ($tam > 0) {
            $valor = intval(fread($f, $tam));
        }
        fclose($f);
    }
    return $valor;
}

function nombreMes($num) {
    if ($num == 1) {
        return "Enero";
    } elseif ($num == 2) {
        return "Febrero";
    } elseif ($num == 3) {
        return "Marzo";
    } elseif ($num == 4) {
        return "Abril";
    } elseif ($num == 5) {
        return "Mayo";
    } elseif ($num == 6) {
        return "Junio";
    } elseif ($num == 7) {
        return "Julio";
    } elseif ($num == 8) {
        return "Agosto";
    } elseif ($num == 9) {
        return "Septiembre";
    } elseif ($num == 10) {
        return "Octubre";
    } elseif ($num == 11) {
        return "Noviembre";
    } elseif ($num == 12) {
        return "Diciembre";
    } else {
        return "";
    }
}

function validarAlumno($nombre, $correo, $edad, $dni, $telefono, $clave, $curso) {
    $error = "";

    if (empty($nombre)) {
        $error = $error . "El nombre no puede estar vacio.<br>";
    } elseif (strlen($nombre) < 3) {
        $error = $error . "El nombre debe tener al menos 3 caracteres.<br>";
    }

    if (empty($correo)) {
        $error = $error . "El correo no puede estar vacio.<br>";
    } elseif (!preg_match("/@/", $correo) || !preg_match("/\./", $correo)) {
        $error = $error . "El formato del correo no es valido.<br>";
    }

    if (empty($edad)) {
        $error = $error . "La edad no puede estar vacia.<br>";
    } elseif (!is_numeric($edad) || intval($edad) <= 0 || intval($edad) > 120) {
        $error = $error . "La edad debe ser un numero valido.<br>";
    } else {
        $edadNum = intval($edad);
        if ($edadNum < 10) {
            $error = $error . "Si la edad es menor a 10 anos no puede inscribirse en ningun curso.<br>";
        } elseif ($curso == "PHP" && $edadNum < 12) {
            $error = $error . "Para el curso de PHP la edad minima es de 12 anos.<br>";
        } elseif ($curso == "Python" && $edadNum < 11) {
            $error = $error . "Para el curso de Python la edad minima es de 11 anos.<br>";
        }
    }

    if (empty($dni)) {
        $error = $error . "El DNI no puede estar vacio.<br>";
    } elseif (!is_numeric($dni) || strlen($dni) != 8) {
        $error = $error . "El DNI debe tener exactamente 8 digitos numericos.<br>";
    }

    if (empty($telefono)) {
        $error = $error . "El telefono no puede estar vacio.<br>";
    } elseif (!is_numeric($telefono) || strlen($telefono) < 8) {
        $error = $error . "El telefono debe ser numerico y tener al menos 8 digitos.<br>";
    }

    if (empty($clave)) {
        $error = $error . "La contrasena no puede estar vacia.<br>";
    } else {
        if (!preg_match("/[a-z]/", $clave)) {
            $error = $error . "La contrasena debe tener al menos 1 letra minuscula.<br>";
        }
        if (!preg_match("/[A-Z]/", $clave)) {
            $error = $error . "La contrasena debe tener al menos 1 letra mayuscula.<br>";
        }
        if (!preg_match("/[0-9]/", $clave)) {
            $error = $error . "La contrasena debe tener al menos 1 numero.<br>";
        }
        if (!preg_match("/[!@#$%&*?.+_:;=-]/", $clave)) {
            $error = $error . "La contrasena debe tener al menos 1 caracter especial.<br>";
        }
    }

    if (empty($curso)) {
        $error = $error . "Debe elegir un curso.<br>";
    }

    return $error;
}
?>
