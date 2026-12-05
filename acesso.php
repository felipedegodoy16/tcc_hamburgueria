<?php

require_once 'classe/Acesso.php';

$acesso = new Acesso();

$acesso->emailAcesso = $_POST['email-acesso'];
$acesso->senhaAcesso = hash('sha512', $_POST['senha-acesso'] . "oldstreetnossafamilia");

for($i = 0; $i < 50; $i++){
    $acesso->senhaAcesso = hash('sha512', $acesso->senhaAcesso);
}

$acesso->verificar();
?>