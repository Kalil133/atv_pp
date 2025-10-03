<?php
echo "<h2>2. Variáveis e Operações</h2>";

$valor1 = 12;
$valor2 = 4;

$resultado_soma = $valor1 + $valor2;
$resultado_subtracao = $valor1 - $valor2;
$resultado_multiplicacao = $valor1 * $valor2;
$resultado_divisao = $valor1 / $valor2;

echo "<p>Valores utilizados: $valor1 e $valor2</p>";
echo "<p>Resultado da soma: $resultado_soma</p>";
echo "<p>Resultado da subtração: $resultado_subtracao</p>";
echo "<p>Resultado da multiplicação: $resultado_multiplicacao</p>";
echo "<p>Resultado da divisão: " . number_format($resultado_divisao, 2) . "</p>";
echo "<a href='index.php'>← Voltar</a>";
?>