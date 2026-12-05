<?php
	session_start();
	$_SESSION['logged'] = $_SESSION['logged'] ?? False;
?>
<!DOCTYPE HTML>
<html class="notranslate" translate="no">
	<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Nossa Família</title>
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

	<!-- <link href='https://fonts.googleapis.com/css?family=Work+Sans:400,300,600,400italic,700' rel='stylesheet' type='text/css'> -->
	
	<!-- Animate.css -->
	<link rel="stylesheet" href="css/animate.css">
	<!-- Icomoon Icon Fonts-->
	<link rel="stylesheet" href="css/icomoon.css">
	<!-- Bootstrap  -->
	<link rel="stylesheet" href="css/bootstrap.css">

	<!-- Magnific Popup -->
	<link rel="stylesheet" href="css/magnific-popup.css">

	<!-- Owl Carousel  -->
	<link rel="stylesheet" href="css/owl.carousel.min.css">
	<link rel="stylesheet" href="css/owl.theme.default.min.css">

	<!-- Theme style  -->
	<link rel="stylesheet" href="css/style.css">

	<!-- CSS About -->
	<link rel="stylesheet" href="css/about.css">

	<!-- favicon -->
	<link rel="shortcut icon" href="images/favicon.ico" type="image/x-icon">

	<!-- Modernizr JS -->
	<script src="js/modernizr-2.6.2.min.js"></script>
	<!-- FOR IE9 below -->
	<!--[if lt IE 9]>
	<script src="js/respond.min.js"></script>
	<![endif]-->

	</head>
	<body>		
	<div class="gtco-loader"></div>
	
	<div id="page">
		<nav id="menu" class="gtco-nav" role="navigation">
			<div class="gtco-container">
				<div class="row">
					<div class="col-xs-2">
						<div id="gtco-logo"><a href="index.php">Lanchonete's</a></div>
					</div>
					<div class="col-xs-8 text-center menu-1">
						<ul>
							<li><a href="index.php">Home</a></li>
							<li class="active"><a href="about.php">Sobre</a></li>
							<li class="has-dropdown">
								<a href="#">Cardápio ▼</a>
								<ul class="dropdown">
									<li><a href="menu.php#lanches">Lanches</a></li>
									<li><a href="menu.php#bebidas">Bebidas</a></li>
									<li><a href="menu.php#porcoes">Porções</a></li>
									<li><a href="menu.php#milk-shakes">Milk-shakes</a></li>
								</ul>
							</li>
							<li><a href="contact.php">Contato</a></li>
						</ul>
					</div>
					<div class="col-xs-2 text-right hidden-xs menu-2">
						<ul>
							<?php include_once 'logout.php';?>
						</ul>
					</div>
				</div>
			</div>
		</nav>

	<header id="gtco-header" class="gtco-cover gtco-cover-sm parallax" role="banner" style="background-image:url(../all-tcc/images/old/_MG_6202.jpg);">
		<div style="backdrop-filter: brightness(20%);">
			<div class="gtco-container">
				<div class="row">
					<div class="col-md-8 col-md-offset-2 text-center">
						<div class="display-t">
							<div class="display-tc animate-box" data-animate-effect="fadeIn">
								<h1>Nossa Família</h1>
								<h2>Conheça um pouco de nossa história</h2>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</header>
	
	<!-- Quem somos -->
	<div class="gtco-section">
		<div class="gtco-container">
			<div class="row animate-box">
				<div class="col-md-8 col-md-offset-2 text-center gtco-heading gtco-heading-sm">
					<h2>Quem somos?</h2>
				</div>
			</div>
			<div class="row animate-box">
				<div class="center-about">
					<div class="col-md-6 col-sm-12">
						<p style="text-align: justify;">Começamos a cozinhar apenas por hobby, porém, com a indicação de alguns amigos , decidimos começar a fazer nossa história como uma lanchonete. Nossa história se inicia em uma garagem, onde sempre utilizamos da culinária artesanal, o que sempre foi um diferencial de nossos produtos.</p>
						<p style="text-align: justify;">Após alguns anos de muito trabalho, conseguimos juntar nossas economias e evoluir nosso estabelecimento para o que somos atualmente. Crescemos e hoje atendemos pessoas de todas as partes da cidade com muito amor e alegria, com todo o carinho possível.</p> 
						
					</div>
					<img src="../all-tcc/images/old/_MG_6202.jpg" class="image-about col-md-6 col-sm-12" alt="">
				</div>
			</div>
		</div>
	</div>

	<!-- Equipe -->
	<div id="gtco-team" class="gtco-section" style="padding-top: 0;">
		<div class="gtco-container">
			<div class="row animate-box">
				<div class="col-md-8 col-md-offset-2 text-center gtco-heading">
					<h2>Nossa equipe</h2>
				</div>
			</div>
			<div class="row">
				<div class="col-md-4 animate-box" data-animate-effect="fadeIn">
					<div class="gtco-staff">
						<img class="img-pessoas" src="images/pessoas/pessoa-1.jpg" alt="Load Fail">
						<h3>Cléber da Silva</h3>
						<strong class="role">Chapeiro</strong>
						<p>Nosso chapeiro conta com uma grande experiência na cozinha, tendo passado por várias lanchonetes.</p>
						<ul class="gtco-social-icons">
							<li><a href="#"><i class="icon-facebook"></i></a></li>
							<li><a href="#"><i class="icon-twitter"></i></a></li>
							<li><a href="#"><i class="icon-instagram"></i></a></li>
							<li><a href="#"><i class="icon-linkedin"></i></a></li>
						</ul>
					</div>
				</div>
				<div class="col-md-4 animate-box" data-animate-effect="fadeIn">
					<div class="gtco-staff">
						<img class="img-pessoas" src="images/pessoas/pessoa-2.jpg" alt="Load Fail">
						<h3>Luís Pereira</h3>
						<strong class="role">Gerente</strong>
						<p>Luís é o nosso gerente, supervisiona tudo e todos, é os nossos olhos e o principal responsável por tudo acontecer.</p>
						<ul class="gtco-social-icons">
							<li><a href="#"><i class="icon-facebook"></i></a></li>
							<li><a href="#"><i class="icon-twitter"></i></a></li>
							<li><a href="#"><i class="icon-instagram"></i></a></li>
							<li><a href="#"><i class="icon-linkedin"></i></a></li>
						</ul>
					</div>
				</div>
				<div class="col-md-4 animate-box" data-animate-effect="fadeIn">
					<div class="gtco-staff">
						<img class="img-pessoas" src="images/pessoas/pessoa-3.jpg" alt="Load Fail">
						<h3>Cleide Batista</h3>
						<strong class="role">Atendente</strong>
						<p>Dona Cleide, um apelido fofo que demos a nossa mais sorridente e alegre atendente. Precisou de algo? É só falar com ela.</p>
						<ul class="gtco-social-icons">
							<li><a href="#"><i class="icon-facebook"></i></a></li>
							<li><a href="#"><i class="icon-twitter"></i></a></li>
							<li><a href="#"><i class="icon-instagram"></i></a></li>
							<li><a href="#"><i class="icon-linkedin"></i></a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Parallax -->
	<div class="gtco-cover gtco-cover-sm parallax" style="background-image:url(../all-tcc/images/old/_MG_6202.jpg);">
		<div style="backdrop-filter: brightness(20%);">
			<div class="gtco-container">
				<div class="row">
					<div class="col-md-8 col-md-offset-2 text-center">
						<div class="display-t">
							<div class="display-tc animate-box" data-animate-effect="fadeIn">
								<div class="icones-about">
									<img class="icones" src="../all-tcc/images/icons/hamburguer.png" alt="" style="max-width: 100%;">
									<img class="icones" src="../all-tcc/images/icons/refri.png" alt="" style="max-width: 100%;">
									<img class="icones" src="../all-tcc/images/icons/batatas.png" alt="" style="max-width: 100%;">
									<img class="icones" src="../all-tcc/images/icons/sundae.png" alt="" style="max-width: 100%;">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Rodapé -->

	<footer id="gtco-footer" role="contentinfo">
		<div class="gtco-container">
			<div class="row row-pb-md">
				<div class="col-md-4 gtco-widget">
					<h3>A Família Old</h3>
					<p>Venha conhecer nossa família em nosso estabeleicmento, localizado em Itapira-SP.</p>
				</div>
				<div class="col-md-2 col-sm-4 col-xs-6 col-md-push-1">
					<ul class="gtco-footer-links">
						<li><a href="index.php#show-horario" class="footer-links">Horários</a></li>
						<li><a href="about.php" class="footer-links">Sobre</a></li>
						<li><a href="contact.php" class="footer-links">Contato</a></li>
					</ul>
				</div>

				<div class="col-md-2 col-sm-4 col-xs-6 col-md-push-1">
					<ul class="gtco-footer-links">
						<li><a href="menu.php" class="footer-links">Cardápio</a></li>
						<li><a href="menu.php#lanches" class="footer-links">Lanches</a></li>
						<li><a href="menu.php#bebidas" class="footer-links">Bebidas</a></li>
						<li><a href="menu.php#porcoes" class="footer-links">Porções</a></li>
						<li><a href="menu.php#milk-shakes" class="footer-links">Milk-Shakes</a></li>
					</ul>
				</div>
			</div>

			<div class="row copyright">
				<div class="col-md-12">
					<p class="pull-left">
						<small class="block">&copy; Old Street Burger, Itapira-SP</small> 
						<small class="block">Todos os direitos reservados.</small>
					</p>
					<p class="pull-right">
						<ul class="gtco-social-icons pull-right">
							<li><a href="#"><i class="icon-instagram"></i></a></li>
							<li><a href="#"><i class="icon-facebook"></i></a></li>
							<li><a href="#"><i class="icon-linkedin"></i></a></li>
						</ul>
					</p>
				</div>
				<a href="lgpd.html" style="text-align: center;">Políticas e Termos de Privacidade</a>
			</div>
		</div>
	</footer>
	</div>

	<div class="gototop js-top">
		<a href="#" class="js-gotop"><i class="icon-arrow-up"></i></a>
	</div>
	
	<!-- jQuery -->
	<script src="js/jquery.min.js"></script>
	<!-- jQuery Easing -->
	<script src="js/jquery.easing.1.3.js"></script>
	<!-- Bootstrap -->
	<script src="js/bootstrap.min.js"></script>
	<!-- Waypoints -->
	<script src="js/jquery.waypoints.min.js"></script>
	<!-- Carousel -->
	<script src="js/owl.carousel.min.js"></script>
	<!-- countTo -->
	<script src="js/jquery.countTo.js"></script>
	<!-- Magnific Popup -->
	<script src="js/jquery.magnific-popup.min.js"></script>
	<script src="js/magnific-popup-options.js"></script>
	<!-- Main -->
	<script src="js/main.js"></script>

	</body>
</html>

