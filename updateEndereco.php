<?php

session_start();
$_SESSION['logged'] = $_SESSION['logged'] ?? False;

include_once "classe/Conexao.php";

$retirada = $_POST['retirada'];
$cep = $_POST['cep'];
$estado = $_POST['estado'];
$cidade = $_POST['cidade'];
$bairro = $_POST['bairro'];
$rua = $_POST['rua'];
$numero = $_POST['numero'];
$complemento = $_POST['complemento'];
$pagamento = $_POST['pagamento'];

$dbh = Conexao::getConexao();

$sth = $dbh->prepare('UPDATE pedidos SET nome_cliente = :nome_cliente, retirada = :retirada, cep = :cep, estado = :estado, cidade = :cidade, bairro = :bairro, rua = :rua, numero = :numero, complemento = :complemento, pagamento = :pagamento WHERE idUser = :idUser AND status_pedido = "U"');

$sth->bindParam(':nome_cliente', $_SESSION['nome']);
$sth->bindParam(':retirada', $retirada);
$sth->bindParam(':cep', $cep);
$sth->bindParam(':estado', $estado);
$sth->bindParam(':cidade', $cidade);
$sth->bindParam(':bairro', $bairro);
$sth->bindParam(':rua', $rua);
$sth->bindParam(':numero', $numero);
$sth->bindParam(':complemento', $complemento);
$sth->bindParam(':pagamento', $pagamento);
$sth->bindParam(':idUser', $_SESSION['id']);

$sth->execute();

echo "<script>alert('Pedido enviado com sucesso.')
window.location.href = 'menu.php'</script>";