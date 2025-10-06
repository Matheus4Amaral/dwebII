<?php
/**
 * Calculadora avançada com várias operações solicitadas:
 * - Operações básicas: + - * /
 * - Logaritmo natural: ln(x)
 * - Raiz de grau n: n-ésima raiz de x
 * - Exponenciação: x^y
 * - Funções trigonométricas: sin, cos, tan (entradas em radianos)
 * - Conversão entre retangular (a + bi) e polar (r, theta)
 *
 * O código valida entradas inválidas (ex.: divisão por zero, raiz de grau 0,
 * logaritmo de número não positivo) e retorna mensagens de erro.
 */

// --- Funções auxiliares ---
// Soma: retorna a + b
function soma(float $a, float $b): float { return $a + $b; }

// Subtração: retorna a - b
function subtracao(float $a, float $b): float { return $a - $b; }

// Multiplicação: retorna a * b
function multiplicacao(float $a, float $b): float { return $a * $b; }

// Divisão com validação: lança exceção se divisor for zero
function divisao(float $a, float $b)
{
    if ($b == 0.0) {
        throw new InvalidArgumentException('Divisão por zero');
    }
    return $a / $b;
}

// Logaritmo natural: validação para entrada positiva
function ln(float $x)
{
    if ($x <= 0.0) {
        throw new InvalidArgumentException('Logaritmo de número não positivo');
    }
    return log($x);
}

// Potência: x^y
function potencia(float $x, float $y): float { return pow($x, $y); }

// Raiz enésima: calcula a^(1/n) com validações básicas
function raiz_n(float $x, float $n)
{
    if ($n == 0.0) {
        throw new InvalidArgumentException('Grau da raiz não pode ser zero');
    }
    // Para números negativos e n par, retornamos erro (não tratamos raízes complexas aqui)
    if ($x < 0 && fmod($n, 2) == 0) {
        throw new InvalidArgumentException('Raiz par de número negativo (resultado complexo)');
    }
    // Usamos pow, que já suporta n negativo
    return pow($x, 1.0 / $n);
}

// Funções trigonométricas (entrada em radianos)
function seno(float $x): float { return sin($x); }
function cosseno(float $x): float { return cos($x); }
function tangente(float $x): float { return tan($x); }

// Conversão retangular -> polar: recebe (a, b) e retorna raio e ângulo em radianos
function retangularParaPolar(float $a, float $b): array
{
    $r = hypot($a, $b); // sqrt(a^2 + b^2)
    $theta = atan2($b, $a); // ângulo em radianos entre -pi e pi
    return ['r' => $r, 'theta' => $theta];
}

// Conversão polar -> retangular: recebe (r, theta) e retorna partes real/imag
function polarParaRetangular(float $r, float $theta): array
{
    $a = $r * cos($theta);
    $b = $r * sin($theta);
    return ['a' => $a, 'b' => $b];
}

// --- Exemplos de uso / testes simples ---
// Exibe um cabeçalho simples para os testes
echo "--- Testes da Calculadora ---\n";

// Operações básicas: soma, subtração, multiplicação e divisão
echo "Soma 2 + 3 = " . soma(2,3) . "\n";
echo "Subtracao 5 - 1 = " . subtracao(5,1) . "\n";
echo "Multiplicacao 4 * 2.5 = " . multiplicacao(4,2.5) . "\n";
try { echo "Divisao 10 / 2 = " . divisao(10,2) . "\n"; } catch (Exception $e) { echo $e->getMessage() . "\n"; }

// Logaritmo natural e potencia
try { echo "ln(2.718281828) ≈ " . ln(2.718281828) . "\n"; } catch (Exception $e) { echo $e->getMessage() . "\n"; }
echo "2^8 = " . potencia(2,8) . "\n";

// Raiz enésima: exemplo da raiz cúbica
try { echo "Raiz cúbica de 27 = " . raiz_n(27,3) . "\n"; } catch (Exception $e) { echo $e->getMessage() . "\n"; }

// Funções trigonométricas: entradas em radianos
echo "sin(pi/2) = " . seno(M_PI/2) . "\n";
echo "cos(0) = " . cosseno(0) . "\n";
echo "tan(pi/4) = " . tangente(M_PI/4) . "\n";

// Conversões entre representações de números complexos
$ret = retangularParaPolar(1, 1);
printf("Retangular (1 + i) -> Polar: r=%.4f, theta=%.4f rad\n", $ret['r'], $ret['theta']);
$rec = polarParaRetangular($ret['r'], $ret['theta']);
printf("Polar -> Retangular: a=%.4f, b=%.4f\n", $rec['a'], $rec['b']);

// Testes de erros (com tratamento) para demonstrar validações
try { divisao(1,0); } catch (Exception $e) { echo "Erro esperado: " . $e->getMessage() . "\n"; }
try { raiz_n(-4,2); } catch (Exception $e) { echo "Erro esperado: " . $e->getMessage() . "\n"; }
try { ln(-1); } catch (Exception $e) { echo "Erro esperado: " . $e->getMessage() . "\n"; }

?>
