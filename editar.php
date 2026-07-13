<?php

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>editar</title>
</head>

<body>
    <form>
        <label for="nome">Nome</label>
        <input type="text" name="nome" id="nome">
        <button id="atualizar_pessoa">Atualizar</button>
    </form>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const atualizar_pessoa = document.getElementById("atualizar_pessoa");
            const parametros = new URLSearchParams(window.location.search);
            const id = parametros.get('id');
            const url = "http://localhost:8080/crud-api/Controller/pessoas.php";
            const nome = document.getElementById('nome')

            fetch(`${url}?id=${id}`)
                .then(resp => resp.json())
                .then(dados => nome.value = dados.nome)

            atualizar_pessoa.addEventListener("click", (e) => {
                e.preventDefault();
                fetch(url, {
                    method: 'PUT',
                    headers: {
                        "Content-Type": "application/json"
                    },
                    body: JSON.stringify({
                        id,
                        nome: nome.value
                    })
                })

            })
        });
    </script>
</body>

</html>