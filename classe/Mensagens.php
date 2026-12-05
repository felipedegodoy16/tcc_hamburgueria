<?php
include_once "classe/Conexao.php";

class Usuarios
{
    public $id;
    public $nome;
    public $email;
    public $mensagem;

    public function _construct($id = false)
    {
        if ($id) {
            $this->id = $id;
        }
    }

    public function inserir()
    {
        $sql = "INSERT INTO mensagens (nome, email, mensagem) VALUES (
            '" . $this->nome . "',
            '" . $this->email . "',
            '" . $this->mensagem . "')";
        $stmt = Conexao::getConexao()->prepare($sql);
        $stmt->execute() or die(print_r($stmt->errorInfo(), true));
    }
}

?>