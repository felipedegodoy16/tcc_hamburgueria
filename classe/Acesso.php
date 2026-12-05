<?php

include_once 'classe/Conexao.php';

class Acesso
{
    public $id;
    public $emailAcesso;
    public $senhaAcesso;

    public function _construct($id = false)
    {
        if ($id) {
            $this->id = $id;
        }
    }
    
    public function verificar()
    {

        try{
            $dbh = Conexao::getConexao();

            $sth = $dbh->prepare('SELECT id, email, senha, nome, cargo FROM usuarios WHERE email LIKE :email AND senha LIKE :senha');
            $sth->bindValue(":email", $this->emailAcesso, PDO::PARAM_STR);
            $sth->bindValue(":senha", $this->senhaAcesso, PDO::PARAM_STR);
            
            $sth->execute();
            $lista = $sth->fetchAll();

            foreach($lista as $ls)
            {   
                $ls['id'];
                $ls['email'];
                $ls['senha'];
                $ls['cargo'];
            }
            if(count($lista) > 0){
                session_start();
                $_SESSION['logged'] = True;
                $_SESSION['id'] = $ls['id'];
                $_SESSION['nome'] = $ls['nome'];
                $_SESSION['email'] = $ls['email'];
                if($ls['cargo'] == "U"){
                    header('Location: index.php');
                } else {
                    header('Location: admin.php');
                }
            } else {
                echo '<script>alert("Email ou senha inválidos.")
                history.back()
                </script>';
            }

            return $lista;
        }catch(Exception $e)
        {
            echo "Exceção " . $e;
        }
    }
}
?>