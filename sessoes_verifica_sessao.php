<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Verificar sessão</title>

	<?php 

     session_start();

     if ($_SESSION['nome']! = "master") {
       session_destroy();
       header("location:sessao_bloqueando_paginas.php");
     }

	 ?>
</head>
<body>
   <b>Pagina autorizada!!</b>
</body>
</html>