<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        // Função que agrupa arquivos por extensão
        function agruparPorExtensao($arquivos) {
            $result = [];
            // Função interna para "achatar" o array multidimensional
            $flatten = function($arr) use (&$flatten) {
                $out = [];
                foreach ($arr as $item) {
                    if (is_array($item)) {
                        // Se for array, chama recursivamente
                        $out = array_merge($out, $flatten($item));
                    } else {
                        // Se for string, remove espaços extras nas pontas
                        $out[] = trim($item);
                    }
                }
                return $out;
            };
            // Achata o array para facilitar o processamento
            $todos = $flatten($arquivos);
            foreach ($todos as $arquivo) {
                // Remove todos os espaços do nome do arquivo
                $arquivo = preg_replace('/\s+/', '', $arquivo);
                // Separa o nome do arquivo pela pontuação do ponto
                $partes = explode('.', $arquivo);
                if (count($partes) > 1) {
                    // Pega a extensão (última parte, já em minúsculo)
                    $ext = strtolower(array_pop($partes));
                    // Reconstrói o nome do arquivo completo
                    $nome = implode('.', $partes) . '.' . $ext;
                    // Adiciona ao array associativo pela extensão
                    $result[$ext][] = $nome;
                }
            }
            // Ordena alfabeticamente os arquivos de cada extensão
            foreach ($result as &$lista) {
                sort($lista, SORT_STRING | SORT_FLAG_CASE);
            }
            // Ordena as extensões em ordem alfabética
            ksort($result);
            return $result;
        }

        // Exemplo de uso da função
        $arquivos = [
            " doc1 . txt ", // arquivo com espaços
            [" imagem .jpg ", " planilha . xlsx ", [" relatorio . docx ", " foto . png "]], // arrays aninhados
            " dados . csv "
        ];

        // Chama a função e armazena o resultado
        $resultado = agruparPorExtensao($arquivos);
        // Exibe o resultado formatado na tela
        echo '<pre>';
        print_r($resultado);
        echo '</pre>';
    ?>
</body>
</html>