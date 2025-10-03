<?php
echo "<h2>5. Numero Par ou impar</h2>";

if ($_POST) {
    $numero = intval($_POST['numero']);
    if ($numero % 2 == 0) {
        echo "<p>O numero <strong>$numero</strong> é <strong>PAR</strong></p>";
    } else {
        echo "<p>O numero <strong>$numero</strong> é <strong>ÍMPAR</strong></p>";
    }
}
?>

<form method="POST">
    <input type="number" name="numero" placeholder="Digite um número" required>
    <button type="submit">Verificar</button>
</form>

<a href='index.php'>← Voltar</a>