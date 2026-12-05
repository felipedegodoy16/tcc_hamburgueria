<?php
	session_start();
	$_SESSION['logged'] = $_SESSION['logged'] ?? False;
?>
<!DOCTYPE HTML>
<html class="notranslate" translate="no">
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

	<!-- Icomoon Icon Fonts-->
	<link rel="stylesheet" href="css/icomoon.css">

    <!-- favicon -->
	<link rel="shortcut icon" href="images/favicon.ico" type="image/x-icon">

	</head>
  	<body style="margin-top: 5em; margin-bottom: 5em;">
		<main class="finalizar-center">
			<div class="card" style="width: 40rem;">
				<div class="card-body">
					<h5 class="card-title text-center">Finalizar pedido</h5>
					<table class="table">
						<thead>
							<tr>
								<th class="text-center" scope="col">Produto</th>
								<th class="text-center" scope="col">Observação</th>
								<th class="text-center" scope="col">Quantidade</th>
							</tr>
						</thead>
						<tbody id="table-finalizar">
							
						</tbody>
						<tfoot id="footer-table">
							<tr>
								<th></th>
								<th></th>
								<th id="footer-total">

								</th>
							</tr>
						</tfoot>
					</table>
					<button type="button" id="pedido-finalizado" class="btn btn-primary float-right btn-confirm">Avançar</button>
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
		<!-- Script finalização -->
		<script async src="./js/finalizar.js"></script>
  	</body>
</html>