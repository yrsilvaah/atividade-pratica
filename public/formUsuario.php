<?php

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de usuário</title>
    
</head>
<body>

    <h1>Cadastro de usuário</h1>

    <form action="usuario.php" method="post" onsubmit="return validar()">
        <input type="text" name="username" placeholder="username"><br><br>
        <input type="text" name="password" placeholder="password"><br><br>
        <input type="submit" value="Cadastrar">
    </form>
    <script src="js/validacao.js"></script>
</body>
</html>
