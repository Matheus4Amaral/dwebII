<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        // Função: substituirExpressoes
        // Objetivo: procurar expressões entre colchetes [ ... ] na string e
        // substituir cada uma pelo resultado da expressão, se for uma
        // expressão aritmética simples (apenas dígitos, operadores e parênteses).
        //
        // Observação de segurança: a função usa eval() para calcular a expressão.
        // Para mitigar riscos, valida-se a expressão com uma regex que permite
        // somente números, operadores + - * / , ponto decimal e parênteses.
        // Ainda assim, em produção, evite eval ou use um parser seguro.
        function substituirExpressoes($string) {
            // 1) Usa preg_replace_callback para encontrar todos os trechos entre [ e ]
            //    e substitui cada ocorrência usando o callback fornecido.
            return preg_replace_callback('/\[(.*?)\]/', function($matches) {
                // 2) Captura a expressão interna (entre colchetes)
                $expr = $matches[1];

                // 3) Remove espaços em branco da expressão para facilitar a validação
                $expr = preg_replace('/\s+/', '', $expr);

                // 4) Valida que a expressão contém apenas caracteres permitidos:
                //    dígitos, operadores (+ - * /), ponto decimal e parênteses.
                //    Se passar na validação, avaliaremos a expressão.
                if (preg_match('/^[0-9+\-\*\/\.\(\)]+$/', $expr)) {
                    $result = 0;
                    // 5) Avalia a expressão usando eval. Aqui atribuimos o valor a
                    //    $result. Mantemos o mesmo comportamento do código original.
                    eval('$result = ' . $expr . ';');
                    // 6) Retorna o resultado da avaliação que substituirá o trecho original
                    return $result;
                }
                // 7) Se a expressão não for válida, retorna o próprio trecho original
                //    sem alteração (por exemplo: [texto] permanece [texto])
                else
                    return $matches[0];
            }, $string);
        }

        // Exemplo de uso: substitui expressões aritméticas entre colchetes
        $string = "A soma de [2+2] e simples , mas [10/2+3] já exige mais .";
        echo substituirExpressoes($string);
     ?>
</body>
</html>