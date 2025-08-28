<?php
// ===============================
// Ejercicios de Lógica en PHP
// Archivo: index.php
// ===============================

// 1. Serie Fibonacci
function generarFibonacci($n) {
    $fibonacci = [];

    if ($n >= 1) $fibonacci[] = 0;
    if ($n >= 2) $fibonacci[] = 1;

    for ($i = 2; $i < $n; $i++) {
        $fibonacci[$i] = $fibonacci[$i - 1] + $fibonacci[$i - 2];
    }

    return $fibonacci;
}

// 2. Números Primos
function esPrimo($numero) {
    if ($numero <= 1) return false;

    for ($i = 2; $i <= sqrt($numero); $i++) {
        if ($numero % $i == 0) return false;
    }

    return true;
}

// 3. Palíndromos
function esPalindromo($texto) {
    $limpio = strtolower(preg_replace("/[^A-Za-z0-9]/", "", $texto));
    return $limpio === strrev($limpio);
}

// === Ejecución de ejemplos ===
echo "Serie Fibonacci de 10 términos:\n";
print_r(generarFibonacci(10));
echo "\n";

$numero = 29;
echo "El número $numero " . (esPrimo($numero) ? "es primo" : "no es primo") . ".\n\n";

$cadena = "Anita lava la tina";
echo "\"$cadena\" " . (esPalindromo($cadena) ? "es un palíndromo" : "no es un palíndromo") . ".\n";
?>
