<?php

session_start();
$_SESSION['logged'] = $_SESSION['logged'] ?? False;

include_once "classe/Conexao.php";

$contentType = isset($_SERVER["CONTENT_TYPE"]) ? trim($_SERVER["CONTENT_TYPE"]) : "";

if($contentType === "application/json"){

    $conteudo = trim(file_get_contents("php://input"));

    $conteudo_lanches = json_decode($conteudo, true);

    if(!is_array($conteudo_lanches)){
        http_response_code(400);
        echo json_encode(['msg' => "Erro: a requisição solicitada não existe."]);
    } else {
        $dbh = Conexao::getConexao();

        foreach($conteudo_lanches as $valor){
            for($i = 0; $i < count($valor); $i++){
                $sth = $dbh->prepare('INSERT INTO pedidos (idUser, nome_produto, qtde, obs, status_pedido) VALUES (:idUser, :nome, :qtde, :obs, "U")');

                $sth->bindParam(':idUser', $_SESSION['id']);
                $sth->bindParam(':nome', $valor[$i]['nome']);
                $sth->bindParam(':qtde', $valor[$i]['qtde']);
                $sth->bindParam(':obs', $valor[$i]['obs']);

                $sth->execute();
            }
        }

        http_response_code(200);
        echo "<script>alert('Pedido enviado com sucesso.')</script>";
    }
} else {
    http_response_code(400);
    echo json_encode(['msg' => "Erro: a requisição solicitada não existe."]);
}