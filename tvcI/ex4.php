<?php

/**
 * Soma o total de vendas por vendedor.
 *
 * @param array $vendas Array de vendas onde cada item tem as chaves 'vendedor', 'valor' e 'data'.
 * @return array Associativo com nome do vendedor => total (float)
 */
function totalVendasPorVendedor(array $vendas): array
{
	// 1) Inicializa o array associativo que armazenará os totais por vendedor
	$totais = [];

	// 2) Percorre cada venda no array de entrada
	foreach ($vendas as $venda) {
		// 2.1) Validação mínima: checa se as chaves necessárias existem
		if (!isset($venda['vendedor']) || !isset($venda['valor'])) {
			// Se faltar informação, pulamos este registro
			continue;
		}

		// 2.2) Normaliza os valores: nome como string e valor como float
		$nome = (string) $venda['vendedor'];
		$valor = (float) $venda['valor'];

		// 2.3) Se for a primeira venda deste vendedor, inicializa o acumulador
		if (!isset($totais[$nome])) {
			$totais[$nome] = 0.0;
		}

		// 2.4) Acumula o valor da venda
		$totais[$nome] += $valor;
	}

	// 3) Retorna o array associativo com os totais por vendedor
	return $totais;
}

?>

<?php
// Exemplo de entrada (conforme enunciado)
$vendas = [
	['vendedor' => 'João',  'valor' => 150.00, 'data' => '2024-10-01'],
	['vendedor' => 'Maria', 'valor' => 200.00, 'data' => '2024-10-02'],
	['vendedor' => 'João',  'valor' => 100.00, 'data' => '2024-10-03'],
	['vendedor' => 'Pedro', 'valor' => 250.00, 'data' => '2024-10-04'],
	['vendedor' => 'Maria', 'valor' => 300.00, 'data' => '2024-10-05'],
];

$resultado = totalVendasPorVendedor($vendas);

// Imprimir resultado no formato do enunciado
foreach ($resultado as $vendedor => $total) {
	echo "'$vendedor' => " . number_format($total, 2, '.', '') . ",\n";
}

?>

