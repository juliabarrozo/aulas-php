<?php

require_once ('conexao.php');

?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Alunos</title>
    <style>
        body {
            display: flex;
            flex-direction: column;
            align-items: center;
            font-family: Arial, sans-serif;
        }

        button {
            margin-top: 10px;
            background-color: #FF5F5D;
            font-family: Arial, sans-serif;
            border: 1px;
            width: 100px;
            height: 30px;
        }

        input {
            margin-bottom: 10px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

    </style>
</head>
<body>
    <h1>Login</h1>
    <label for="email">Email</label>
    <input type="text" name="email" id="email">

    <label for="senha">Senha</label>
    <input type="password" name="senha" id="senha">

    <button type="submit">Enviar</button>
</body>
</html>
