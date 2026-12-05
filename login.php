<!DOCTYPE HTML>
<html class="notranslate" translate="no">
	<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Acessar</title>
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Free HTML5 Website Template by gettemplates.co" />
	<meta name="keywords" content="free website templates, free html5, free template, free bootstrap, free website template, html5, css3, mobile first, responsive" />
	<meta name="author" content="gettemplates.co" />

	<!--
		Oxygen by gettemplates.co
		Twitter: http://twitter.com/gettemplateco
		URL: http://gettemplates.co
	-->

  	<!-- Facebook and Twitter integration -->
	<meta property="og:title" content=""/>
	<meta property="og:image" content=""/>
	<meta property="og:url" content=""/>
	<meta property="og:site_name" content=""/>
	<meta property="og:description" content=""/>
	<meta name="twitter:title" content="" />
	<meta name="twitter:image" content="" />
	<meta name="twitter:url" content="" />
	<meta name="twitter:card" content="" />

	<!-- Theme style  -->


    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">

  	<!-- Icomoon Icon Fonts-->
	  <link rel="stylesheet" href="css/icomoon.css">

    <!-- CSS da login -->
    <link rel="stylesheet" href="css/login.css">

    <!-- favicon -->
	  <link rel="shortcut icon" href="images/favicon.ico" type="image/x-icon">

	</head>
  <body>
    <main>
        <div class="login-center">
            <h1>Acesse sua conta!</h1>
            <form method="post" action="acesso.php" class="login-center" style="padding: 0;">
                <div>
                    <input type="email" class="form-control campos-login" id="email-acesso" name="email-acesso" placeholder="Email" maxlength="50" style="background-color: #f0f0f0; filter: opacity(80%);" required>
                </div>
                <div class="campos-login">
                  <div class="senha-magica">
                    <input type="password" class="form-control senha-revelar" id="password" name="senha-acesso" placeholder="Senha" minlength="8" maxlength="30" style="background-color: #f0f0f0; filter: opacity(80%);" required>
                    <i class="olho-magico olho-login icon-eye" id="olho-confirm"></i>
                  </div>
                    <small><a href="#">Esqueceu a senha?</a></small>
                </div>
                <button class="btn-acessar">Acessar</button>
                <p>Ainda não possui uma conta? <a href="#" data-toggle="modal" data-target="#modalExemplo" style="cursor: pointer;">Cadastre-se aqui!</a></p>
                <a href="lgpd.html">Políticas e Termos de Privacidade</a>
            </form>
        </div>
    </main>

    <!-- Modal -->
    <div class="modal fade" id="modalExemplo" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 1000;">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Cadastro</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form method="post" action="gravar-usuarios.php" enctype="multipart/form-data">
                        <div class="form-group">
                          <label class="form-cadastro" for="name">Nome</label>
                          <input type="text" class="form-control input-cadastro" name="name" id="name" aria-describedby="name" placeholder="Digite o nome" maxlength="100" required>
                          <small style="color: orange;">Apenas o primeiro e último nome</small>
                        </div>
                        <div class="form-group">
                          <label class="form-cadastro" for="telephone">Telefone</label>
                          <input type="text" class="form-control input-cadastro" name="telephone" id="telephone" aria-describedby="telephone" placeholder="Digite com o DDD" maxlength="20" required>
                        </div>
                        <div class="form-group">
                          <label class="form-cadastro" for="email">E-mail</label>
                          <input type="email" class="form-control input-cadastro" name="email" id="email" aria-describedby="email" placeholder="Digite o e-mail" maxlength="50" required>
                        </div>
                        <div class="form-group">
                          <label class="form-cadastro" for="cpf">CPF</label>
                          <input type="text" class="form-control input-cadastro" name="cpf" id="cpf" aria-describedby="cpf" placeholder="Ex: 99999999999" maxlength="11" required>
                        </div>
                        <div class="form-group">
                          <label class="form-cadastro" for="passwordCadastro">Senha</label>
                          <div class="senha-magica">
                            <input type="password" class="form-control input-cadastro senha-revelar" name="passwordCadastro" id="passwordCadastro" placeholder="Digite sua senha" minlength="8" maxlength="30" required>
                            <i class="olho-magico icon-eye" id="olho-cadastro"></i>
                          </div>
                        </div>
                        <div class="form-group">
                          <label class="form-cadastro" for="passwordConfirm">Confirme sua senha</label>
                          <div class="senha-magica">
                            <input type="password" class="form-control input-cadastro senha-revelar" name="passwordConfirm" id="passwordConfirm" placeholder="Digite sua senha" minlength="8" maxlength="30" required>
                            <i class="olho-magico icon-eye" id="olho-confirm"></i>
                          </div>
                        </div>
                        <div class="modal-footer">
                          <input type="reset" class="btn btn-secondary btn-cancelar" value="Limpar">
                          <input type="submit" class="btn btn-primary btn-cadastrar" id="cadastro" onclick="verificarSenha()" value="Cadastrar">
                        </div>
                      </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript (Opcional) -->
    <!-- jQuery primeiro, depois Popper.js, depois Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
    <!-- JS de revelar senha -->
    <script src="js/revelar-senha.js"></script>
  </body>
</html>