<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro</title>
</head>

<body>
    <form>
        <label for="nome"></label>
        <input type="text" name="nome" id="nome">

        <button type="submit" id="cadastrar_pessoas">Cadastrar</button>

        <br>

        <label for="excluir"></label>
        <input type="text" name="excluir" id="excluir">
        <button id="btn_excluir">Excluir pessoas</button>
        <br><br>
        <button type="button" id="mostrar_pessoas">Listar pessoas</button>
    </form>
    <div id="lista"></div>
    <script src="script.js"></script>
</body>

</html>