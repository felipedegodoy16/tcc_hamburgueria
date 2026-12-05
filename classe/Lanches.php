<?php
include_once "classe/Conexao.php";

class Lanches
{
    public $id;
    public $nome;
    public $imagem;
    public $descricao;
    public $preco;
    public $tipo;

    public function _construct($id = false)
    {
        if ($id) {
            $this->id = $id;
        }
    }

    public function listar()
    {
        $sql = "SELECT id, nome, imagem, descricao, preco, tipo 
                FROM lanches";
        $conexao = Conexao::getConexao()->prepare($sql);
        $resultado = $conexao->query($sql);
        $lista = $resultado->fetchAll();
        return $lista;
    }
}

?>