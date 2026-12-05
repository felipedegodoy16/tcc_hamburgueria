<?php
	session_start();
	$_SESSION['logged'] = $_SESSION['logged'] ?? False;
?>
<!DOCTYPE HTML>
<html class="notranslate" translate="no" width="auto">
	<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Finalização</title>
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

    <!-- CSS da página -->
    <link rel="stylesheet" href="css/finalizar.css">

    <!-- favicon -->
	<link rel="shortcut icon" href="images/favicon.ico" type="image/x-icon">

	</head>
  	<body style="margin-top: 5em; margin-bottom: 5em;">
		<main class="finalizar-center">
			<div class="card" style="width: 40rem;">
				<div class="card-body">
					<h5 class="card-title text-center">Finalizar pedido</h5>
					<form action="updateEndereco.php" method="POST">
                        <div class="input-group">
                            <div class="input-group-prepend input-center">
                                <div class="input-center input-entrega">
                                    <input type="radio" class="checked" id="entrega" aria-label="Botão radio para acompanhar input text" name="retirada" value="Entrega" checked>
                                    <label class="label-final" for="entrega">Entrega</label>
                                </div>
                                <div class="input-center input-comer">
                                    <input type="radio" class="checked" id="local" aria-label="Botão radio para acompanhar input text" name="retirada" value="Local">
                                    <label class="label-final" for="local">Local</label>
                                </div>
                                <div class="input-center input-retirada">
                                    <input type="radio" class="checked" id="retirada" aria-label="Botão radio para acompanhar input text" name="retirada" value="Retirada">
                                    <label class="label-final" for="retirada">Retirada</label>
                                </div>
                            </div>
                            <div class="endereco" id="endereco">
                                <p class="forma-pagamento">Endereço</p>
                                <div class="form-group">
                                    <label class="form-cadastro" for="cep">CEP</label>
                                    <input type="text" class="form-control" name="cep" id="cep" aria-describedby="cep" placeholder="Digite o CEP" maxlength="11">
                                </div>
                                <div class="form-group">
                                    <label class="form-cadastro" for="estado">Estado</label>
                                    <input type="text" class="form-control" name="estado" id="estado" aria-describedby="estado" placeholder="Digite o estado" maxlength="100">
                                </div>
                                <div class="form-group">
                                    <label class="form-cadastro" for="cidade">Cidade</label>
                                    <input type="text" class="form-control" name="cidade" id="cidade" aria-describedby="cidade" placeholder="Digite a cidade" maxlength="100">
                                </div>
                                <div class="form-group">
                                    <label class="form-cadastro" for="bairro">Bairro</label>
                                    <input type="text" class="form-control" name="bairro" id="bairro" aria-describedby="bairro" placeholder="Digite o bairro" maxlength="100">
                                </div>
                                <div class="form-group">
                                    <label class="form-cadastro" for="rua">Rua</label>
                                    <input type="text" class="form-control" name="rua" id="rua" aria-describedby="rua" placeholder="Digite a rua" maxlength="100">
                                </div>
                                <div class="form-group">
                                    <label class="form-cadastro" for="numero">Número</label>
                                    <input type="text" class="form-control" name="numero" id="numero" aria-describedby="numero" placeholder="Digite o número" maxlength="6">
                                </div>
                                <div class="form-group">
                                    <label class="form-cadastro" for="complemento">Complemento</label>
                                    <input type="text" class="form-control" name="complemento" id="complemento" aria-describedby="complemento" placeholder="Digite o complemento" maxlength="100">
                                </div>
                            </div>
                            <p class="forma-pagamento">Forma de pagamento</p>
                            <div class="input-group-prepend input-group-pagamento">
                                <div class="input-pagamento">
                                    <input type="radio" class="checked" id="dinheiro" aria-label="Botão radio para acompanhar input text" name="pagamento" value="Dinheiro" checked>
                                    <label class="label-final" for="dinheiro">Dinheiro</label>
                                </div>
                                <div class="input-pagamento">
                                    <input type="radio" class="checked" id="debito" aria-label="Botão radio para acompanhar input text" name="pagamento" value="Debito">
                                    <label class="label-final" for="debito">Cartão de débito</label>
                                </div>
                                <div class="input-pagamento">
                                    <input type="radio" class="checked" id="credito" aria-label="Botão radio para acompanhar input text" name="pagamento" value="Credito">
                                    <label class="label-final" for="credito">Cartão de crédito</label>
                                </div>
                                <div class="input-pagamento">
                                    <input type="radio" class="checked" id="pix" aria-label="Botão radio para acompanhar input text" name="pagamento" value="Pix">
                                    <label class="label-final" for="pix">Pix (gerado na maquininha)</label>
                                </div>
                            </div>
                        </div>
					    <input type="submit" class="btn btn-primary float-right btn-confirm" value="Confirmar">
				    </form>
				</div>
			</div>
		</main>

		<footer style="display: flex; justify-content: center; margin-top: 2em;">
			<a href="lgpd.html" style="color: #F77F00;">Políticas e Termos de Privacidade</a>
		</footer>

		<!-- JavaScript (Opcional) -->
		<!-- jQuery primeiro, depois Popper.js, depois Bootstrap JS -->
		<script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
		<!-- <script src="js/verificacoes.js"></script> -->
        <!-- Script cep -->
	    <script async src="./js/cep.js"></script>
  	</body>
</html>