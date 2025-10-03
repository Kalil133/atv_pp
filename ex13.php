<?php
echo "<h2>13. Contador de Vogais</h2>";

function contarVogais($texto) {
    $vogais = ['a', 'e', 'i', 'o', 'u'];
    $total = 0;
    
    foreach (str_split(strtolower($texto)) as $caractere) {
        if (in_array($caractere, $vogais)) {
            $total++;
        }
    }
    
    return $total;
}

if ($_POST) {
    $texto = $_POST['texto'];
    $quantidade = contarVogais($texto);
    
    echo "<p>Texto: <strong>$texto</strong></p>";
    echo "<p>Quantidade de vogais: <strong>$quantidade</strong></p>";
}
?>

<form method="POST">
    <input type="text" name="texto" placeholder="Digite uma palavra" required>
    <button type="submit">Contar Vogais</button>
</form>

<a href='index.php'>← Voltar</a>