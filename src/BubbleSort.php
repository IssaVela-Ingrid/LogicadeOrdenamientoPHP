<?php
/**
 * Ordena un array de números en orden descendente usando Bubble Sort.
 * @param array $numeros El array de números a ordenar.
 * @return array El array ordenado.
 */
function bubbleSort(array $numeros): array
{
    $n = count($numeros);
    for ($i = 0; $i < $n; $i++) {
        for ($j = 0; $j < $n - $i - 1; $j++) {
            // Se comparan los elementos adyacentes
            if ($numeros[$j] < $numeros[$j + 1]) {
                // Se intercambian si el primero es menor que el segundo
                $temp = $numeros[$j];
                $numeros[$j] = $numeros[$j + 1];
                $numeros[$j + 1] = $temp;
            }
        }
    }
    return $numeros;
}
?>