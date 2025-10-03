<?php
echo "<h2>9. Tabuada</h2>";

if ($_POST) {
    $valor = intval($_POST['valor']);
    echo "<h3>Tabuada do $valor</h3>";
    
    for ($contador = 1; $contador <= 10; $contador++) {
        $produto = $valor * $contador;
        echo "<p>$valor × $contador = <strong>$produto</strong></p>";
    }
}
?>

<form method="POST">
    <input type="number" name="valor" placeholder="Digite um número" required>
    <button type="submit">Gerar Tabuada</button>
</form>

<a href='index.php'>← Voltar</a>