<?php
echo "<h2>14. Cadastro Simples</h2>";

if ($_POST) {
    $nome_completo = trim($_POST['nome_completo']);
    $endereco_email = trim($_POST['endereco_email']);
    $anos_idade = trim($_POST['anos_idade']);
    
    $mensagens_erro = [];
    
    if (empty($nome_completo)) $mensagens_erro[] = "Nome é obrigatório";
    if (empty($endereco_email)) $mensagens_erro[] = "E-mail é obrigatório";
    if (empty($anos_idade)) $mensagens_erro[] = "Idade é obrigatória";
    
    if (empty($mensagens_erro)) {
        echo "<h3>Dados Cadastrados:</h3>";
        echo "<table border='1'>";
        echo "<tr><th>Campo</th><th>Valor</th></tr>";
        echo "<tr><td>Nome</td><td>$nome_completo</td></tr>";
        echo "<tr><td>E-mail</td><td>$endereco_email</td></tr>";
        echo "<tr><td>Idade</td><td>$anos_idade anos</td></tr>";
        echo "</table>";
    } else {
        echo "<div style='color:red'><strong>Erros:</strong><ul>";
        foreach ($mensagens_erro as $erro) {
            echo "<li>$erro</li>";
        }
        echo "</ul></div>";
    }
}
?>

<form method="POST">
    <input type="text" name="nome_completo" placeholder="Nome completo" value="<?= $_POST['nome_completo'] ?? '' ?>">
    <input type="email" name="endereco_email" placeholder="E-mail" value="<?= $_POST['endereco_email'] ?? '' ?>">
    <input type="number" name="anos_idade" placeholder="Idade" min="0" value="<?= $_POST['anos_idade'] ?? '' ?>">
    <button type="submit">Cadastrar</button>
</form>

<a href='index.php'>← Voltar</a>