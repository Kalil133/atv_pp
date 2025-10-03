<?php
echo "<h2>15. Calculadora Simples</h2>";

if ($_POST) {
    $valor1 = floatval($_POST['valor1']);
    $valor2 = floatval($_POST['valor2']);
    $operador = $_POST['operador'];
    $total = 0;
    
    switch ($operador) {
        case 'adicao':
            $total = $valor1 + $valor2;
            $sinal = "+";
            break;
        case 'diferenca':
            $total = $valor1 - $valor2;
            $sinal = "-";
            break;
        case 'produto':
            $total = $valor1 * $valor2;
            $sinal = "×";
            break;
        case 'quociente':
            if ($valor2 != 0) {
                $total = $valor1 / $valor2;
                $sinal = "÷";
            } else {
                $total = "Erro: Divisão por zero!";
                $sinal = "÷";
            }
            break;
    }
    
    echo "<p><strong>Resultado:</strong> $valor1 $sinal $valor2 = $total</p>";
}
?>

<form method="POST">
    <input type="number" step="any" name="valor1" placeholder="Primeiro número" required>
    
    <select name="operador" required>
        <option value="adicao">Adição (+)</option>
        <option value="diferenca">Subtração (-)</option>
        <option value="produto">Multiplicação (×)</option>
        <option value="quociente">Divisão (÷)</option>
    </select>
    
    <input type="number" step="any" name="valor2" placeholder="Segundo número" required>
    <button type="submit">Calcular</button>
</form>

<a href='index.php'>← Voltar</a>