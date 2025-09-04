<?php

session_start();
include "conexao.php";

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>The Underground PUB - Painel de Controle</title>
<link href="css/estilos.css" rel="stylesheet" type="text/css" />
</head>
<body>
	<div id="principal">
    		<div id="boxlogin">
    		<div id="logologin"></div>
        	<div id="titulobox">Sistema Underground</div>
			<form id="formlogin" name="formlogin" action="logar.php" method="post" onsubmit="return critica()">
				<div id="userlogin">Login: <input type="text" name="txt_login" id="txt_login" size="30" style="font-size:18px" /></div>
        		<div id="usersenha">Senha: <input type="password" name="txt_senha" id="txt_senha" size="30" style="font-size:18px" /></div>
				<div id="botaosubmit"><input type="submit" name="button" id="button" value="   Entrar   " style="font-size:18px;" /></div>
			</form>
        </div>
    </div>
</body>
</html>
