<!DOCTYPE HTML>
<html class="notranslate" translate="no">
	<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<title>Admin</title>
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
    <!-- <meta http-equiv="refresh" content="10"/> -->

	<!-- Theme style  -->


    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">

    <!-- Icomoon Icon Fonts-->
	<link rel="stylesheet" href="css/icomoon.css">

    <!-- CSS da login -->
    <link rel="stylesheet" href="css/admin.css">

    <!-- favicon -->
	<link rel="shortcut icon" href="images/favicon.ico" type="image/x-icon">

	</head>
    <body>
        <main>
            <div class="d-flex div-card" style="margin: 5em;">
                <?php
                    $sql = "SELECT * FROM pedidos WHERE status_pedido = 'U'";
                    $conexao = new PDO('mysql:host=127.0.0.1;dbname=oldstreet','root','');
                    $resultado = $conexao->query($sql);
                    $lista = $resultado->fetchAll();
                ?>
                <?php foreach($lista as $ls): ?>
                    <div class="card col-lg-2 col-md-3 col-sm-4" style="width: 18rem; margin: 1em;">
                        <div class="card-body d-flex">
                            <h5 class="card-title"><?php echo $ls['nome_produto'];?></h5>
                            <h6 class="card-subtitle mb-2 text-muted"><?php echo $ls['qtde'];?>x</h6>
                            <?php if($ls['obs'] != ""): ?>
                            <details class="details-obs">
                                <summary>Observações</summary>
                                <p class="card-text"><?php echo $ls['obs'];?></p>
                            </details>
                            <?php endif ?>
                            <p class="card-text"><?php echo $ls['nome_cliente'];?></p>
                            <p class="card-text"><?php echo $ls['retirada'];?></p>
                            <p class="card-text id-produto d-none"><?php echo $ls['id'];?></p>
                            <div class="ready-trash d-flex">
                                <i class="icon-trash icone trash"></i>
                                <i class="icon-block icone block"></i>
                            </div>
                        </div>
                    </div>
                <?php endforeach ?>
            </div>
        </main>

        <!-- JavaScript (Opcional) -->
        <!-- jQuery primeiro, depois Popper.js, depois Bootstrap JS -->
        <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
        <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
        <!-- JS pedido pronto ou excluído -->
        <script src="js/ready.js"></script>
    </body>
</html>