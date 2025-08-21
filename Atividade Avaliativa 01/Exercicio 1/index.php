
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Validar Cadastro</title>
</head>
<body>
    <h2>Senha de validação</h2>
    <form method="post">
        Digite a senha: <input type="password" name="senha">
        <button type="submit">Entrar</button>
    </form>

    <?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $senhaCorreta = 1234;
    $senhaDigitada = $_POST["senha"];

    if ($senhaDigitada == $senhaCorreta) {
        echo "ACESSO PERMITIDO";
    } else {
        echo "ACESSO NEGADO";
    }
}
?>

</body>
</html>    
