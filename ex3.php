<?php
echo "<h2>3. Concatenação de Strings</h2>";

if ($_POST) {
    $primeiro_nome = $_POST['primeiro_nome'];
    $ultimo_nome = $_POST['ultimo_nome'];
    echo "<p>Olá, <strong>$primeiro_nome $ultimo_nome</strong>, seja bem-vindo(a)!</p>";
}
?>

<form method="POST">
    <input type="text" name="primeiro_nome" placeholder="Primeiro nome" required>
    <input type="text" name="ultimo_nome" placeholder="Último nome" required>
    <button type="submit">Enviar</button>
</form>

<a href='index.php'>← Voltar</a>