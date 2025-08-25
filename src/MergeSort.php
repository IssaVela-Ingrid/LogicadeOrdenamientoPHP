<?php
/**
 * Ordena un array de cadenas de texto alfabéticamente usando Merge Sort.
 * @param array $lista El array de palabras a ordenar.
 * @return array El array ordenado.
 */
function mergeSort(array $lista): array
{
    // Caso base de la recursión
    if (count($lista) <= 1) {
        return $lista;
    }

    // Dividir el array en dos mitades
    $mid = floor(count($lista) / 2);
    $left = array_slice($lista, 0, $mid);
    $right = array_slice($lista, $mid);

    // Llamada recursiva para ordenar ambas mitades
    $left = mergeSort($left);
    $right = mergeSort($right);

    // Unir las mitades ordenadas
    $merged = [];
    $leftIndex = 0;
    $rightIndex = 0;

    while ($leftIndex < count($left) && $rightIndex < count($right)) {
        if ($left[$leftIndex] <= $right[$rightIndex]) {
            $merged[] = $left[$leftIndex];
            $leftIndex++;
        } else {
            $merged[] = $right[$rightIndex];
            $rightIndex++;
        }
    }

    // Agregar elementos restantes
    while ($leftIndex < count($left)) {
        $merged[] = $left[$leftIndex];
        $leftIndex++;
    }
    while ($rightIndex < count($right)) {
        $merged[] = $right[$rightIndex];
        $rightIndex++;
    }

    return $merged;
}
?>