<?php

include_once "classe/Conexao.php";

$contentType = isset($_SERVER["CONTENT_TYPE"]) ? trim($_SERVER["CONTENT_TYPE"]) : "";

if($contentType === "application/json"){

    $conteudo = trim(file_get_contents("php://input"));

    $conteudo_id = json_decode($conteudo, true);

    $dbh = Conexao::getConexao();
    
    $sth = $dbh->prepare('UPDATE pedidos SET status_pedido = "R" WHERE id = :id');

    $sth->bindParam(':id', $conteudo_id);
    $sth->execute();

    http_response_code(200);
} else {
    http_response_code(400);
    echo json_encode(['msg' => "Erro: a requisição solicitada não existe."]);
}