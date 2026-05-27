<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Sessao - Implementando formularios</title>
	<?php 

     if ($_POST) {
     	session_start();
     	$_SESSION['nome] = $_POST[nome];
     	$_SESSION['senha] = $_POST ['nome];

     	header("location:sessao_formulario.php");
     }

	 ?>
</head>
<body>
     <form action ="sessao_implementando_formularios.php"method="post">
     	<label for= "nome">Nome:</label>
     	<input type="text" nome="nome" id="nome">
     	<label for="senha">Senha:</label>
     	<input type="password" nome = "senha" id="senha">
     	<input type="submit" nome="enviar" value="Enviar">

</body>
</html>