<?php
	session_start();
	$_SESSION['logged'] = $_SESSION['logged'] ?? False;
?>
<!DOCTYPE HTML>
<html class="notranslate" translate="no">
	<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Cardápio</title>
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

	<!-- Carrossel Bootstrap -->
	<link rel="stylesheet" href="css/carousel.css">

	<!-- Css do menu -->
	<link rel="stylesheet" href="css/menu.css"> 

	<!-- Favicon -->
	<link rel="shortcut icon" href="images/favicon.ico" type="image/x-icon">

	<!-- CSS carrinho -->
	<link rel="stylesheet" href="css/carrinho.css">

	<!-- Modernizr JS -->
	<script src="js/modernizr-2.6.2.min.js"></script>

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
							<li class="active has-dropdown">
								<a href="#">Cardápio ▼</a>
								<ul class="dropdown">
									<li><a href="#lanches">Lanches</a></li>
									<li><a href="#bebidas">Bebidas</a></li>
									<li><a href="#porcoes">Porções</a></li>
									<li><a href="#milk-shakes">Milk-shakes</a></li>
								</ul>
							</li>
							<li><a href="contact.php">Contato</a></li>
							<li><a href="#" data-toggle="modal" data-target="#modalCarrinho"><i class="icon-shopping-cart" style="font-size: large;"></i></a></li>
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
  
	  <main class="space-top">

		<!-- Lanches -->

		<div id="lanches" class="cardapio col-md-12 justify-content-center align-items-center" style="display: flex;">

		  <p class="verti">LANCHES</p>

            <?php
                $sql = "SELECT * FROM lanches";
                $conexao = new PDO('mysql:host=127.0.0.1;dbname=oldstreet','root','');
                $resultado = $conexao->query($sql);
                $lista = $resultado->fetchAll();
            ?>
            <?php foreach ($lista as $linha): ?>
            <div class="card col-lg-2 col-md-3 col-sm-4 card-carrinho card-cardapio <?php if($linha['tipo'] == "V"){echo "card-cardapio-veggye";}?>">
                <div class="teste">
                    <p class="more-info <?php if($linha['tipo'] == "V"){echo "more-info-veggye";}?>">i</p>
                </div>
                <img class="card-img-carrinho card-img-top img-fluid" src="images/lanches/<?php echo $linha['imagem']?>" alt="Imagem de capa do card">
                <div class="card-body">
                    <h5 class="card-title-carrinho card-title <?php if($linha['tipo'] == "V"){echo "card-title-veggye";}?>"><?php echo $linha['nome']?></h5>
                    <p class="info <?php if($linha['tipo'] == "V"){echo "info-veggye";}?>"><?php echo $linha['descricao']?></p>
                    <a class="btn-adicionar lanches-add <?php if($linha['tipo'] == "V"){echo "btn-adicionar-veggye";}?>" data-toggle="modal" data-target="#modalProdutos">+ R$ <?php echo $linha['preco']?></a>
                </div>
            </div>
            <?php endforeach ?>
		</div>

        <!-- Bebidas -->

        <div id="bebidas" class="cardapio col-md-12 justify-content-center align-items-center" style="display: flex;">

		  <p class="verti">BEBIDAS</p>

            <?php
                $sql = "SELECT * FROM bebidas";
                $conexao = new PDO('mysql:host=127.0.0.1;dbname=oldstreet','root','');
                $resultado = $conexao->query($sql);
                $lista = $resultado->fetchAll();
            ?>
            <?php foreach ($lista as $linha): ?>
            <div class="card col-lg-2 col-md-3 col-sm-4 card-carrinho card-cardapio-bebidas">
                <img class="card-img-carrinho card-img-top-bebidas" src="images/bebidas/<?php echo $linha['imagem']?>" alt="Imagem de capa do card">
                <div class="card-body">
                    <h5 class="card-title-carrinho card-title-bebidas"><?php echo $linha['nome']?></h5>
					<p class="info"></p>
                    <a class="btn-adicionar" data-toggle="modal" data-target="#modalProdutos">+ R$ <?php echo $linha['preco']?></a>
                </div>
            </div>
            <?php endforeach ?>
		</div>

        <!-- Porções -->

        <div id="porcoes" class="cardapio col-md-12 justify-content-center align-items-center" style="display: flex;">

		  <p class="verti">PORÇÕES</p>

            <?php
                $sql = "SELECT * FROM porcoes";
                $conexao = new PDO('mysql:host=127.0.0.1;dbname=oldstreet','root','');
                $resultado = $conexao->query($sql);
                $lista = $resultado->fetchAll();
            ?>
            <?php foreach ($lista as $linha): ?>
            <div class="card col-lg-2 col-md-3 col-sm-4 card-carrinho card-cardapio">
                <div class="teste">
                    <p class="more-info">i</p>
                </div>
                <img class="card-img-carrinho card-img-top" src="images/porcoes/<?php echo $linha['imagem']?>" alt="Imagem de capa do card">
                <div class="card-body">
                    <h5 class="card-title-carrinho card-title"><?php echo $linha['nome']?></h5>
                    <p class="info"><?php echo $linha['descricao']?></p>
                    <a class="btn-adicionar" data-toggle="modal" data-target="#modalProdutos">+ R$ <?php echo $linha['preco']?></a>
                </div>
            </div>
            <?php endforeach ?>
		</div>

        <!-- Milk-shakes -->

        <div id="milk-shakes" class="cardapio col-md-12 justify-content-center align-items-center" style="display: flex;">

		  <p class="verti">MILK-SHAKES</p>

            <?php
                $sql = "SELECT * FROM milkshakes";
                $conexao = new PDO('mysql:host=127.0.0.1;dbname=oldstreet','root','');
                $resultado = $conexao->query($sql);
                $lista = $resultado->fetchAll();
            ?>
            <?php foreach ($lista as $linha): ?>
            <div class="card col-lg-2 col-md-3 col-sm-4 card-carrinho card-cardapio">
                <div class="teste">
                    <p class="more-info">i</p>
                </div>
                <img class="card-img-carrinho card-img-top" src="images/milk-shakes/<?php echo $linha['imagem']?>" alt="Imagem de capa do card">
                <div class="card-body">
                    <h5 class="card-title-carrinho card-title"><?php echo $linha['nome']?></h5>
                    <p class="info" style="font-size: 14pt;"><?php echo $linha['descricao']?></p>
                    <a class="btn-adicionar" data-toggle="modal" data-target="#modalProdutos">+ R$ <?php echo $linha['preco']?></a>
                </div>
            </div>
            <?php endforeach ?>
		</div>
	  </main>

	<!-- Modal Produtos -->

	<div class="modal fade" id="modalProdutos" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 2002;">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header modal-produtos">
                    <h5 class="modal-title" id="exampleModalLabel">Produto</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body" id="modal-obs">
					<div class="obs-modal">
						<div id="info-lanche">
							
						</div>
					</div>
                    <form method="post" action="" enctype="multipart/form-data">
						<div class="row form-group">
							<div class="col-md-12 contact-form">
								<label for="observacao">Observação</label>
								<textarea name="observacao" id="observacao" cols="30" maxlength="200" rows="5" class="form-control" placeholder="Faça suas observações"></textarea>
							</div>
						</div>
                        <div class="modal-footer">
							<?php
								if($_SESSION['logged'] == 1){
									echo '<a class="btn btn-primary btn-cadastrar" id="add-produto" data-dismiss="modal">Adicionar</a>';
								} else {
									echo '<p class="account-menu">Não acessou sua conta ainda? Acesse-a ou crie uma <a class="" href="login.php" id="add-produto">aqui</a></p>';
								}
							?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

	<!-- Modal Carrinho -->

	<div class="modal fade" id="modalCarrinho" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true" style="z-index: 2002;">
		<div class="modal-dialog" role="document">
			<div class="modal-content">
				<div class="modal-header" style="display: flex; align-items: center; justify-content: space-between;">
					<h5 class="modal-title" id="exampleModalLabel">Carrinho</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Fechar" style="line-height: inherit;">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<table class="table cart-table">
						<thead>
							<tr>
								<th scope="col">Produto</th>
								<th scope="col">Observação</th>
								<th scope="col">Preço</th>
							</tr>
						</thead>
						<tbody id="table-products" class="body-table">
							
						</tbody>
						<tfoot class="rodape-tabela">
							<tr>
								<th></th>
								<th></th>
								<th id="total-price">
									
								</th>
							</tr>
						</tfoot>
					</table>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-secondary btn-cancelar" data-dismiss="modal">Cancelar</button>
					<a class="btn btn-primary btn-cadastrar" id="finalizar-compra">Comprar</a>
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
						<li><a href="#lanches" class="footer-links">Lanches</a></li>
						<li><a href="#bebidas" class="footer-links">Bebidas</a></li>
						<li><a href="#porcoes" class="footer-links">Porções</a></li>
						<li><a href="#milk-shakes" class="footer-links">Milk-Shakes</a></li>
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
	<!-- Info cardápio -->
	<script src="js/info-menu.js"></script>
	<!-- Observações Produtos -->
	<script async src="js/observacao.js"></script>
	<!-- Script carrinho -->
	<script async src="js/carrinho.js"></script>

	</body>
</html>

