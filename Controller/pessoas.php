<?php
    require_once __DIR__ . "/../Models/Pessoa.php";

    $pessoas = new Pessoa();
    if($_SERVER["REQUEST_METHOD"] === "GET"){
        if(isset($_GET["id"]) && !empty($_GET["id"])){
            $id = $_GET["id"]; 
            $dados = $pessoas->mostrarPessoa($id);
            echo json_encode($dados);
            die();
        }

        $dados = $pessoas->mostrarPessoas();
        echo json_encode($dados);
    }

    elseif($_SERVER["REQUEST_METHOD"] === "POST"){
        $dados = json_decode(file_get_contents("php://input"), true);
        $nome = $dados["nome"];
        $pessoas->cadastrarPessoas($nome);
        echo json_encode($nome);
    }

    elseif($_SERVER["REQUEST_METHOD"] === "DELETE"){
        $dados = json_decode(file_get_contents("php://input"), true);
        $id = $dados["id"];
        $pessoas->excluirPessoas($id);
        echo json_encode($id);
    }

    elseif($_SERVER["REQUEST_METHOD"] === "PUT"){
        $dados = json_decode(file_get_contents("php://input"), true); 
        $id = $dados["id"];
        $nome = $dados["nome"];
        $pessoas->editarPessoas($nome , $id);
        echo json_encode([$id , $nome]);
    }

?>