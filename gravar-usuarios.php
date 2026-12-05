<?php

require_once 'classe/Usuarios.php';

$usuario = new Usuarios();

$usuario->nome = $_POST['name'];
$usuario->telefone = $_POST['telephone'];
$usuario->email = $_POST['email'];
$usuario->cpf = $_POST['cpf'];
$usuario->senhaCadastro = hash('sha512', $_POST['passwordCadastro'] . "oldstreetnossafamilia");
$usuario->senhaConfirm = hash('sha512', $_POST['passwordConfirm'] . "oldstreetnossafamilia");
$usuario->cargo = "U";

for($i = 0; $i < 50; $i++){
    $usuario->senhaCadastro = hash('sha512', $usuario->senhaCadastro);
    $usuario->senhaConfirm = hash('sha512', $usuario->senhaConfirm);
}

if ($usuario->senhaCadastro == $usuario->senhaConfirm) {
    $cpfValido = validaCPF($usuario->cpf);
    if($cpfValido == true){
        $usuario->inserir();
        echo '<script>alert("Usuário cadastrado com sucesso!")
        window.location.href = "login.php"</script>';
    } else {
        echo '<script>alert("O cpf inserido não é um cpf válido!")
        history.back()</script>';
    }
} else {
    echo '<script>alert("As senhas estão diferentes, favor tentar novamente!")
    history.back()</script>';
}



function validaCPF($cpf) {
    // Extrai somente os números
    $cpf = preg_replace( '/[^0-9]/is', '', $cpf );
     
    // Verifica se foi informado todos os digitos corretamente
    if (strlen($cpf) != 11) {
        return false;
    }

    // Verifica se foi informada uma sequência de digitos repetidos. Ex: 111.111.111-11
    if (preg_match('/(\d)\1{10}/', $cpf)) {
        return false;
    }

    // Faz o calculo para validar o CPF
    for ($t = 9; $t < 11; $t++) {
        for ($d = 0, $c = 0; $c < $t; $c++) {
            $d += $cpf[$c] * (($t + 1) - $c);
        }
        $d = ((10 * $d) % 11) % 10;
        if ($cpf[$c] != $d) {
            return false;
        }
    }
    return true;
}
