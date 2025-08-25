<?php
/**
 * Ordena un array de cadenas de texto alfabéticamente usando Insertion Sort.
 * @param array $nombres El array de nombres a ordenar.
 * @return array El array ordenado.
 */
function insertionSort(array $nombres): array
{
    $n = count($nombres);
    for ($i = 1; $i < $n; $i++) {
        $key = $nombres[$i];
        $j = $i - 1;

        // Mover los elementos de la sublista que son mayores
        // que la clave, una posición adelante de su posición actual
        while ($j >= 0 && $nombres[$j] > $key) {
            $nombres[$j + 1] = $nombres[$j];
            $j = $j - 1;
        }
        $nombres[$j + 1] = $key;
    }
    return $nombres;
}
?>