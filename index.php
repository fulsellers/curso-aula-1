<!DOCTYPE html>
<html lang="pt-Br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <title>Document</title>
    <style>

    </style>
</head>
<body>
    <?php
        date_default_timezone_set('America/Sao_Paulo');
        echo "Hello, World!";
        echo "<br>";
        echo date("d/m/Y H:i:s");
        echo "<BR><BR><HR>";

        // Vendo que horas são
        $hora = date("H");

        if($hora > 6 && $hora <=12){
            // Período da manhã
            echo '<div class="alert alert-info">Bom dia!</div>';
        }elseif($hora > 12 && $hora <=18){
            echo '<div class="alert alert-info text-center">Boa tarde</div>';
        }else{
            echo '<div class="alert alert-info">Boa noite!</div>';
        }


        // Tipos variaveis

        // String - Texto
        $souUmaSting = "Sergio";
        $tambemSouString = "2";

        $souInteiro = 1;

        $souFloat = 1.5;

        $a = "1";
        $b = "3";
        $c = $a . $b;

        echo $c;


        

    ?>

        <div class="row">
            <div class="col col-4 text-center">
                <div class="card card-body">
                    TESTE
                </div>
            </div>
            <div class="col col-4 text-center">2</div>
            <div class="col col-4 text-center">3</div>
        </div>

        <div class="btn btn-primary  ml-3 mt-1">Salvar</div>

<script>

</script>
</body>
</html>

