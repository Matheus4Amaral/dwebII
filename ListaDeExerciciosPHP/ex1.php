<?php
/**
 * Verifica se uma palavra ou texto é um palíndromo.
 *
 * Regras adotadas:
 * - Ignora espaços em branco e sinais de pontuação.
 * - Considera letras sem diferença entre maiúsculas/minúsculas.
 *
 * @param string $texto Texto a ser verificado
 * @return bool true se for palíndromo, false caso contrário
 */
function isPalindromo(string $texto): bool
{
    // 1) Normalizar o texto: remover espaços e pontuação, deixar tudo em minúsculas
    //    preg_replace usando expressão regular para manter apenas letras e números
    $limpo = preg_replace('/[^\p{L}\p{N}]+/u', '', $texto);
    // 1.1) Converter para minúsculas (multibyte-safe)
    $limpo = mb_strtolower($limpo, 'UTF-8');

    // 2) Inverter a string limpa
    //    mb_str_split disponível no PHP 7.4+; como alternativa vamos usar preg_split
    $chars = preg_split('//u', $limpo, -1, PREG_SPLIT_NO_EMPTY);
    $reverso = implode('', array_reverse($chars));

    // 3) Comparar a string limpa com a invertida
    return $limpo === $reverso;
}

// --- Exemplos de uso ---
$exemplos = [
    'arara',                // palíndromo simples
    'A man, a plan, a canal: Panama', // famoso exemplo com pontuação
    'Hello, world!',        // não é palíndromo
    'Socorram-me, subi no onibus em Marrocos' // frase palíndroma em PT-BR
];

foreach ($exemplos as $t) {
    $resultado = isPalindromo($t) ? 'SIM' : 'NAO';
    echo "Texto: \"$t\" => Palíndromo? $resultado\n";
}

?>
