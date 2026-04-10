<?php
$texto = "Hola mundo";
$vocales = 0;
for ($i = 0; $i < strlen($texto); $i++) {
    $letra = strtolower($texto[$i]);
    if ($letra == 'a' || $letra == 'e' || $letra == 'i' || $letra == 'o' || $letra == 'u') {
        $vocales++;
    }
}
echo "El número de vocales en el texto es: " . $vocales;