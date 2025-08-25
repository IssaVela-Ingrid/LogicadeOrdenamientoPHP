<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Algoritmos de Ordenamiento</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header><h1>Implementación de Algoritmos de Ordenamiento</h1></header>
    <main>
        <?php
        require_once 'vendor/autoload.php';
        ?>

        <section class="ejercicio">
            <h2>1. Bubble Sort</h2>
            <form action="index.php" method="post">
                <input type="hidden" name="ejercicio" value="bubble_sort">
                <label>Lista de números (ej: 5, -2, 10, 5, 1):</label>
                <input type="text" name="data" required>
                <button type="submit">Ordenar</button>
            </form>
            <?php
            if (isset($_POST['ejercicio']) && $_POST['ejercicio'] == 'bubble_sort') {
                $numeros = array_map('intval', explode(',', $_POST['data']));
                echo "<h3>Lista Original:</h3><p>" . implode(', ', $numeros) . "</p>";
                $resultado = bubbleSort($numeros);
                echo "<h3>Lista Ordenada (Descendente):</h3><p>" . implode(', ', $resultado) . "</p>";
            }
            ?>
        </section>

        <section class="ejercicio">
            <h2>2. Merge Sort</h2>
            <form action="index.php" method="post">
                <input type="hidden" name="ejercicio" value="merge_sort">
                <label>Lista de palabras (ej: manzana, banana, pera):</label>
                <input type="text" name="data" required>
                <button type="submit">Ordenar</button>
            </form>
            <?php
            if (isset($_POST['ejercicio']) && $_POST['ejercicio'] == 'merge_sort') {
                $palabras = array_map('trim', explode(',', $_POST['data']));
                echo "<h3>Lista Original:</h3><p>" . implode(', ', $palabras) . "</p>";
                $resultado = mergeSort($palabras);
                echo "<h3>Lista Ordenada (Alfabéticamente):</h3><p>" . implode(', ', $resultado) . "</p>";
            }
            ?>
        </section>

        <section class="ejercicio">
            <h2>3. Insertion Sort</h2>
            <form action="index.php" method="post">
                <input type="hidden" name="ejercicio" value="insertion_sort">
                <label>Lista de nombres (ej: Carlos, Ana, Luis):</label>
                <input type="text" name="data" required>
                <button type="submit">Ordenar</button>
            </form>
            <?php
            if (isset($_POST['ejercicio']) && $_POST['ejercicio'] == 'insertion_sort') {
                $nombres = array_map('trim', explode(',', $_POST['data']));
                echo "<h3>Lista Original:</h3><p>" . implode(', ', $nombres) . "</p>";
                $resultado = insertionSort($nombres);
                echo "<h3>Lista Ordenada (Alfabéticamente):</h3><p>" . implode(', ', $resultado) . "</p>";
            }
            ?>
        </section>
    </main>
    <footer><p>&copy; Todos los derechos reservados 2025 - IssaVela_Ingrid </p></footer>
</body>
</html>