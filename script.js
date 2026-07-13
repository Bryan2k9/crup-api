document.addEventListener("DOMContentLoaded" , () => {
    const btn_mostrar_cadastros = document.getElementById("mostrar_pessoas");
    const btn_cadastrar_pessoas = document.getElementById("cadastrar_pessoas");
    const btn_excluir_pessoas = document.getElementById("btn_excluir");
    const lista = document.getElementById("lista");
    const url = "http://localhost:8080/crud-api/Controller/pessoas.php";

    btn_mostrar_cadastros.addEventListener("click" , (e) => {
        e.preventDefault();
        lista.innerHTML = "";
        fetch(url)
        .then(resp => resp.json())
        .then(dados => {
            console.log(dados); 

            dados.forEach((pessoas) => {
                lista.innerHTML += `<p >ID = ${pessoas.id} |
                Nome = ${pessoas.nome}</p><a href="editar.php?id=${pessoas.id}">Editar pessoa</a>`;
            });
        });
    });
    btn_cadastrar_pessoas.addEventListener("click" , (e) => {
        e.preventDefault();
        let nome = document.getElementById("nome").value
        fetch(url, {
            method: "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({
                nome
            })
        });
    });
    btn_excluir_pessoas.addEventListener("click" , (e) => {
        e.preventDefault();
        let id = document.getElementById("excluir").value
        fetch(`${url}`, {
          method: "DELETE",
          headers: {
            "Content-Type": "application/json",
          },
          body: JSON.stringify({
            id 
            })
        });      
    });
});

