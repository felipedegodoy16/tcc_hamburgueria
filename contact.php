<?php
	session_start();
	$_SESSION['logged'] = $_SESSION['logged'] ?? False;
?>
<!DOCTYPE HTML>
<html class="notranslate" translate="no">
	<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Contate-nos</title>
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
							<li><a href="about.php">Sobre</a></li>
							<li class="has-dropdown">
								<a href="#">Cardápio ▼</a>
								<ul class="dropdown">
									<li><a href="menu.php#lanches">Lanches</a></li>
									<li><a href="menu.php#bebidas">Bebidas</a></li>
									<li><a href="menu.php#porcoes">Porções</a></li>
									<li><a href="menu.php#milk-shakes">Milk-shakes</a></li>
								</ul>
							</li>
							<li class="active"><a href="contact.php">Contato</a></li>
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

	<header id="gtco-header" class="gtco-cover gtco-cover-sm gtco-contact" role="banner" style="background-image:url(../all-tcc/images/bannerSobre.png);">
		<div style="backdrop-filter: brightness(90%);">
		</div>
	</header>
	
	<div class="gtco-section" style="padding-bottom: 0;">
		<div class="gtco-container">
			<div class="row">
				<div class="col-md-6 animate-box">
					<h3 class="contact-bold">Contato</h3>
					<form action="gravar-mensagens.php" method="post">
						<div class="row contact-form form-group">
							<div class="col-md-6">
								<label for="fname">Nome</label>
								<input type="text" name="c-name" id="fname" class="form-control" placeholder="Digite seu nome" value="<?php
									if($_SESSION['logged'] == 1){
										echo $_SESSION['nome'];
									}
								?>" maxlength="20">
							</div>
							<div class="col-md-6">
								<label for="lname">Sobrenome</label>
								<input type="text" name="c-sobrenome" id="lname" class="form-control" placeholder="Digite seu sobrenome" maxlength="20">
							</div>
						</div>

						<div class="row form-group">
							<div class="col-md-12  contact-form">
								<label for="email">Email</label>
								<input type="email" name="c-email" id="email" class="form-control" placeholder="Seu endereço de Email" value="<?php
									if($_SESSION['logged'] == 1){
										echo $_SESSION['email'];
									}
								?>" maxlength="50">
							</div>
						</div>

						<div class="row form-group">
							<div class="col-md-12 contact-form">
								<label for="message">Mensagem</label>
								<textarea name="c-message" id="message" cols="30" maxlength="200" rows="10" class="form-control" placeholder="Deixe sua opinião" maxlength="200"></textarea>
							</div>
						</div>
						<div class="form-group">
							<input type="submit" value="Enviar mensagem" class="btn btn-primary">
						</div>

					</form>		
				</div>
				<div class="col-md-5 col-md-push-1 animate-box">
					
					<div class="gtco-contact-info">
						<h3 class="contact-bold">Informações de contato</h3>
						<ul>
							<li class="address"><a href="https://goo.gl/maps/6NFtd9MQYLXkxU379">R. Manoel Pereira, 340 - Centro <br> Itapira - SP, CEP 13970-346</a></li>
							<li class="phone"><a href="tel://1938637170">+55 (19)3863-7170</a></li>
							<li class="email"><a href="mailto:oldstreetburger@gmail.com">oldstreetburger@gmail.com</a></li>
						</ul>
					</div>
					<div class="gtco-cover gtco-cover-sm" style="background-color:transparent; padding-top: 4.5rem;">
						<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3687.7396637636725!2d-46.82813468435022!3d-22.438822426982547!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x94c8fdff4b206713%3A0xd5f3ed57045a7495!2sOld%20Street%20Burger%20de%20Itapira!5e0!3m2!1spt-BR!2sbr!4v1676655133780!5m2!1spt-BR!2sbr" width="100%" height="50%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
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
			</div>
			<a href="lgpd.html" style="text-align: center;">Políticas e Termos de Privacidade</a>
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
	<!-- Navbar script -->
	<script src="js/navbar.js"></script>

	</body>
</html>

