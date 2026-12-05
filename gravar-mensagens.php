<?php

require_once 'classe/Mensagens.php';

$mensagem = new Usuarios();

$mensagem->nome = $_POST['c-name'];
$mensagem->email = $_POST['c-email'];
$mensagem->mensagem = $_POST['c-message'];

$mensagem->inserir();
echo '<script>alert("Mensagem enviada com sucesso.")
window.location.href = "contact.php";
</script>';
?>