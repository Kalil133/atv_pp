<?php
echo "<h2>11. Lista de Frutas</h2>";

$frutas = ["Pera", "Mamão", "Melancia", "Abacaxi", "Kiwi"];

echo "<h3>Lista de Frutas:</h3>";
echo "<ul>";

foreach ($frutas as $item) {
    echo "<li>$item</li>";
}

echo "</ul>";
echo "<a href='index.php'>← Voltar</a>";
?>