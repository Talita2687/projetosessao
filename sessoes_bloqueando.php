<!DOCTYPE html>
<html lang=" pt-br">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Bloqueando paginas por sessao</title>

	<?php 
     
     session_start();
     $_SESSION['nome'] = $_POST['nome'];
     $_SESSION['senha'] = $_POST['senha'];

	 ?>
</head>
<body>

 <b>Funcionari:o</b><?php echo $_SESSION['nome']; ?>,logado com sucesso.<b>
 <b>Data de conexão:</b><?php date("d/m/y"); ?><br>
 <b>Hora de conexão:</b><?php date("h:i:s"); ?> <br>

 <a href="sessoes_verificar_sessao.php?>">Área de administrador</a>

</body>
</html>