<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

</head>
<body>
    <?php
        // 1) String de entrada com nomes separados por vírgula
        //    contém espaços extras e variações de caixa (maiúsculas/minúsculas)
        $EntradaString = " Ana ,Joao , maria , Carlos ,ana ,  JOAO ";

        // 2) Array auxiliar que será usado para coletar caracteres não-espaco
        $EntradaArray = [];

        // 3) Percorre cada caractere da string e adiciona ao array apenas os que não são espaços
        //    Esse processo resulta em uma versão da string sem espaços em branco
        for($i = 0; $i < strlen($EntradaString); $i++) 
            if($EntradaString[$i] != " ") 
                array_push($EntradaArray, $EntradaString[$i]);
            
        // 4) Reconstrói a string sem espaços a partir do array de caracteres
        $entradaArrayString = implode("", $EntradaArray);

        // 5) Normaliza a capitalização dos nomes (primeira letra maiúscula)
        //    Utiliza funções multibyte para preservar UTF-8 corretamente
        $entradaArrayString = mb_convert_case($entradaArrayString, MB_CASE_TITLE, "UTF-8");
        

        // 6) Separa a string por vírgula gerando um array de nomes
        $array = explode(',', $entradaArrayString);

        // 7) Remove entradas duplicadas (mantém a primeira ocorrência)
        $arraySemDuplicatas = array_unique($array);

        // 8) Ordena alfabeticamente (ordenação simples de strings)
        sort($arraySemDuplicatas);

        // 9) Imprime o array resultante (mesma forma de saída que o código original)
        print_r($arraySemDuplicatas);

    ?>
</body>
</html>