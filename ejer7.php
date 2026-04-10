<?php
$numeros = [5, 2, 8, 10, 3, 11];
$mayor = $numeros[0];
foreach ($numeros as $n) {
    if ($n > $mayor) {
        $mayor = $n;
    }
}
echo "El número mayor es: " . $mayor;