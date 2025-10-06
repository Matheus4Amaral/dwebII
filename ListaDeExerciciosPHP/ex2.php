<?php
/**
 * Analisa uma função quadrática ax^2 + bx + c e determina:
 * - Pontos de interseção com o eixo x (raízes) quando existirem
 * - Concavidade (se a > 0 => côncava para cima, se a < 0 => côncava para baixo)
 * - Vértice (xv, yv) e valor mínimo/máximo dependendo da concavidade
 *
 * Regras:
 * - Se a == 0, não é uma função do 2º grau (tratamos como caso linear bx + c)
 * - Usamos o discriminante Delta = b^2 - 4ac para decidir número de raízes reais
 */
function analisarQuadratica(float $a, float $b, float $c): array
{
    // 1) Caso especial: a == 0 -> equação linear bx + c = 0
    if ($a == 0.0) {
        if ($b == 0.0) {
            // Constante: c = 0 (infinitas soluções) ou c != 0 (nenhuma solução)
            return [
                'tipo' => 'degenerada',
                'mensagem' => ($c == 0.0) ? 'Identicamente zero (infinitas soluções)' : 'Sem soluções (constante não-zero)'
            ];
        }
        // Solução linear: -c / b
        $x = -$c / $b;
        return [
            'tipo' => 'linear',
            'raizes' => [$x],
            'concavidade' => null,
            'vertice' => null,
        ];
    }

    // 2) Calcula o discriminante (Delta)
    $delta = $b * $b - 4 * $a * $c;

    // 3) Determina concavidade: se a > 0 entao côncava para cima (mínimo), else máximo
    $concavidade = ($a > 0) ? 'conca_va_para_cima' : 'conca_va_para_baixo';

    // 4) Calcula vértice: xv = -b/(2a), yv = f(xv)
    $xv = -$b / (2 * $a);
    $yv = $a * $xv * $xv + $b * $xv + $c;

    $resultado = [
        'tipo' => 'quadratica',
        'a' => $a, 'b' => $b, 'c' => $c,
        'delta' => $delta,
        'concavidade' => $concavidade,
        'vertice' => ['x' => $xv, 'y' => $yv],
    ];

    // 5) Determina raízes reais com base em Delta
    if ($delta > 0) {
        $sqrt = sqrt($delta);
        $x1 = (-$b + $sqrt) / (2 * $a);
        $x2 = (-$b - $sqrt) / (2 * $a);
        $resultado['raizes'] = [$x1, $x2];
    } elseif ($delta == 0) {
        $x = -$b / (2 * $a);
        $resultado['raizes'] = [$x];
    } else {
        // Delta < 0: sem raízes reais
        $resultado['raizes'] = [];
    }

    return $resultado;
}

// --- Exemplos de execução ---
$casos = [
    // duas raízes reais
    ['a' => 1.0, 'b' => -3.0, 'c' => 2.0], // (x-1)(x-2)
    // uma raiz real (delta == 0)
    ['a' => 1.0, 'b' => 2.0, 'c' => 1.0], // (x+1)^2
    // sem raízes reais (delta < 0)
    ['a' => 1.0, 'b' => 0.0, 'c' => 1.0], // x^2 + 1
    // caso linear (a == 0)
    ['a' => 0.0, 'b' => 2.0, 'c' => -4.0], // 2x - 4 = 0 => x=2
];

foreach ($casos as $c) {
    $res = analisarQuadratica($c['a'], $c['b'], $c['c']);
    echo "\nAnalisando: a={$c['a']}, b={$c['b']}, c={$c['c']}\n";
    echo "Delta = {$res['delta']}\n";
    echo "Concavidade: " . ($res['concavidade'] ?? 'N/A') . "\n";
    if (!empty($res['vertice'])) {
        printf("Vertice: x=%.4f, y=%.4f\n", $res['vertice']['x'], $res['vertice']['y']);
    }
    if (!empty($res['raizes'])) {
        foreach ($res['raizes'] as $i => $r) {
            printf("Raiz %d: %.4f\n", $i + 1, $r);
        }
    } else {
        echo "Raízes reais: nenhuma\n";
    }
}

?>
