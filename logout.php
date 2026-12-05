<?php
	if($_SESSION['logged'] == 1){
		echo '<li class="btn-cta"><a href="?logout=1"><span>Sair</span></a></li>';
	} else {
		echo '<li class="btn-cta"><a href="login.php"><span>Acessar</span></a></li>';
	}
?>
<?php
	if(isset($_GET['logout']) && $_GET['logout'] == 1){
		$_SESSION = array();
		session_destroy();
		header('Location: index.php');
	}
?>