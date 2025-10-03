<?php
echo "<h2>7. Notas do Aluno</h2>";

if ($_POST) {
    $prova1 = floatval($_POST['prova1']);
    $prova2 = floatval($_POST['prova2']);
    $media = ($prova1 + $prova2) / 2;
    
    echo "<p>Prova 1: $prova1 | Prova 2: $prova2</p>";
    echo "<p>Média: <strong>" . number_format($media, 1) . "</strong></p>";
    
    if ($media >= 7) {
        echo "<p>Situação: <strong style='color:green'>APROVADO</strong></p>";
    } elseif ($media >= 5) {
        echo "<p>Situação: <strong style='color:orange'>RECUPERAÇÃO</strong></p>";
    } else {
        echo "<p>Situação: <strong style='color:red'>REPROVADO</strong></p>";
    }
}
?>

<form method="POST">
    <input type="number" step="0.1" name="prova1" placeholder="Nota da prova 1" min="0" max="10" required>
    <input type="number" step="0.1" name="prova2" placeholder="Nota da prova 2" min="0" max="10" required>
    <button type="submit">Calcular</button>
</form>

<a href='index.php'>← Voltar</a>