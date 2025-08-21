<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Abastecimento</h2>
    <form method="post"">
    Escolha o tipo de combustivel: <br>
    <select name="combustivel" id="combustivel" >
        <option value="alcool">Alcool</option>
        <option value="gasolina">Gasolina</option>
    </select> <br>

    Litragem: <br>
    <input type="number" name="litros">
    <button type="submit">Calcular</button>

</form>

<?php 
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $litros = $_POST["litros"];
    $combustivel = $_POST["combustivel"];

    if($combustivel == "alcool") {
        if($litros <= 20) {
            $precoTotal = $litros - ($litros * 0.03);
            echo("Valor a ser pago: R$" . $precoTotal);
        } else {
            $precoTotal = $litros - ($litros * 0.05);
            echo("Valor a ser pago: R$" . $precoTotal);
        }
    } 
    if($combustivel == "gasolina") {
        if($litros <= 20) {
            $precoTotal = $litros - ($litros * 0.04);
            echo("Valor a ser pago: R$" . $precoTotal);
        } else {
            $precoTotal = $litros - ($litros * 0.06);
            echo("Valor a ser pago: R$" . $precoTotal);
        }
    }
}
?>
    
</body>
</html>