<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Catálogo de Produtos</title>
        <style>
            /* Pequeno reset/estilo para melhor visualização */
            body { font-family: Arial, Helvetica, sans-serif; margin: 1rem; }
            h1 { font-size: 1.5rem; }
            h2 { font-size: 1.2rem; margin-top: 1rem; }
            ul { padding-left: 1.2rem; }
        </style>
    </head>
    <body>
    <?php
    /**
     * Gera apenas o conteúdo do <body> (h1 + seções por categoria) para evitar
     * duplicação do <html>/<head>/<body> já presente nas linhas superiores.
     *
     * @param array $produtos
     * @return string Conteúdo HTML interno do body
     */
    function gerarConteudoProdutos(array $produtos): string
    {
        // 1) Inicializa o array que vai agrupar produtos por categoria.
        //    Ex.: ['Eletronicos' => [produto1, produto2], 'Moveis' => [produto3]]
        $porCategoria = [];

        // 2) Percorre todos os produtos fornecidos e agrupa-os por categoria.
        foreach ($produtos as $p) {
            // 2.1) Validação mínima: se faltar nome/preço/categoria, ignoramos o registro
            if (!isset($p['categoria']) || !isset($p['nome']) || !isset($p['preco'])) {
                continue;
            }
            // 2.2) Converte a categoria para string (segurança) e adiciona o produto
            $cat = (string) $p['categoria'];
            $porCategoria[$cat][] = $p;
        }

        // 3) Ordena os produtos dentro de cada categoria por preço decrescente.
        //    usort altera a lista in-place; usamos uma função de comparação simples.
        foreach ($porCategoria as $cat => &$lista) {
            usort($lista, function ($a, $b) {
                // operador spaceship: devolve -1, 0 ou 1. Invertemos para decrescente.
                return $b['preco'] <=> $a['preco'];
            });
        }
        // 3.1) unset da referência para evitar side-effects posteriores.
        unset($lista);

        // 4) Construção do HTML do corpo da página.
        //    Começamos com o título principal.
        $out = "<h1>Catálogo de Produtos</h1>\n";

        // 5) Para cada categoria criada, geramos uma seção com subtítulo e lista
        foreach ($porCategoria as $cat => $lista) {
            // 5.1) Abre a seção
            $out .= "<section>\n";
            // 5.2) Subtítulo com o nome da categoria (escapado para evitar XSS)
            $out .= "<h2>Categoria: " . htmlspecialchars($cat, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</h2>\n";
            // 5.3) Abre lista não ordenada
            $out .= "<ul>\n";

            // 5.4) Para cada produto da lista formatamos o nome e o preço
            foreach ($lista as $produto) {
                // 5.4.1) Escapa o nome para saída segura em HTML
                $nome = htmlspecialchars($produto['nome'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                // 5.4.2) Converte o preço para float e formata com 2 casas, vírgula como decimal
                $preco = number_format((float) $produto['preco'], 2, ',', '.');
                // 5.4.3) Adiciona o item da lista no formato solicitado
                $out .= "<li>{$nome} - R\${$preco}</li>\n";
            }

            // 5.5) Fecha a lista e a seção
            $out .= "</ul>\n";
            $out .= "</section>\n";
        }

        // 6) Retorna o HTML gerado para o body
        return $out;
    }

    // --- Exemplo de entrada (conforme enunciado) ---
    $produtos = [
        ['nome' => 'Notebook',   'preco' => 3500, 'categoria' => 'Eletronicos'],
        ['nome' => 'Smartphone', 'preco' => 2200, 'categoria' => 'Eletronicos'],
        ['nome' => 'Cadeira Gamer','preco' => 900,  'categoria' => 'Moveis'],
        ['nome' => 'Mesa Escritório','preco' => 700,'categoria' => 'Moveis'],
    ];

    // Imprimir apenas o conteúdo interno do body (as linhas 1-11 já formam o template)
    echo gerarConteudoProdutos($produtos);
    ?>
    </body>
    </html>
