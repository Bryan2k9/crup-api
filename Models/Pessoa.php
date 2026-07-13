<?php
require_once __DIR__ . "/../conexao.php";
class Pessoa
{
    public function mostrarPessoa($id)
    {
        global $pdo;

        $sql = "SELECT * FROM pessoas where id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $id
        ]);
        $result_pessoas = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result_pessoas;
    }

    public function mostrarPessoas()
    {
        global $pdo;

        $sql = "SELECT * FROM pessoas";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();
        $result_pessoas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $result_pessoas;
    }

    public function cadastrarPessoas($nome)
    {
        global $pdo;

        $sql = "INSERT INTO pessoas(nome) VALUES
            (?)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $nome
        ]);
    }

    public function excluirPessoas($id)
    {
        global $pdo;

        $sql = "DELETE FROM pessoas WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $id
        ]);
    }

    public function editarPessoas($nome, $id)
    {
        global $pdo;

        $sql = "UPDATE pessoas
                    SET nome = ?
                    WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $nome,
            $id
        ]);
    }
}
