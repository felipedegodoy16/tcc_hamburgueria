<?php

include_once "classe/Conexao.php";

class Usuarios
{
    public $id;
    public $nome;
    public $telefone;
    public $email;
    public $cpf;
    public $senhaCadastro;
    public $senhaConfirm;
    public $cargo;

    public function _construct($id = false)
    {
        if ($id) {
            $this->id = $id;
        }
    }

    public function listar()
    {
        $sql = "SELECT email 
                FROM usuarios ORDER BY id";
        $stmt = Conexao::getConexao()->prepare($sql);
        $resultado = $stmt->query($sql);
        $lista = $resultado->fetchAll();
        return $lista;
    }

    public function inserir()
    {
        $sql = "INSERT INTO usuarios (nome, telefone, email, cpf, senha, cargo) VALUES (
            '" . $this->nome . "',
            '" . $this->telefone . "',
            '" . $this->email . "',
            '" . $this->cpf . "',
            '" . $this->senhaConfirm . "',
            '" . $this->cargo . "')";
        $stmt = Conexao::getConexao()->prepare($sql);
        $stmt->execute() or die(print_r($stmt->errorInfo(), true)); 
    }
}

?>