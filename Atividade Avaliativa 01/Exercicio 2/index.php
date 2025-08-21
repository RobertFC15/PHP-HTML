<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculo de Maças</title>
</head>
<body>
    <h2>Calculo do Produto</h2>
    <form method="post"">
    Digite a quantidade de maças: <br>
    <input type="number" name="maca">
    <button type="submit">Calcular</button>
</form>

<?php 
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $maca = $_POST["maca"];
    $precoUnidade = 0.30;
    $precoDuzia = 0.25;

    if($maca >= 12) {
        echo("<b>Total (Desconto Duzia!): R$" . $precoDuzia * $maca);
    } else {
        echo("<b>Total: R$" . $precoUnidade * $maca);
    }

}
?>
</body>
</html>