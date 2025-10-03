<?php
echo "<h2>4. Conversão de Tipos</h2>";

if ($_POST) {
    $numero = floatval($_POST['numero']);
    echo "<p>Número original: $numero</p>";
    echo "<p>Arredondado para cima: " . ceil($numero) . "</p>";
    echo "<p>Arredondado para baixo: " . floor($numero) . "</p>";
    echo "<p>Convertido para inteiro: " . intval($numero) . "</p>";
}
?>

<form method="POST">
    <input type="number" step="0.01" name="numero" placeholder="Digite um número decimal" required>
    <button type="submit">Converter</button>
</form>

<a href='index.php'>← Voltar</a>