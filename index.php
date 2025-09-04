<?php
	include "conexao.php";
	
	session_start();

	if (!isset($_SESSION["txt_login"]) and !isset($_SESSION["txt_senha"])) 
	{
  		print "<script type = 'text/javascript'> location.href = 'login.php'</script>";
	}
	if (!isset($_SESSION[cliente][LOGIN]))
	{
		echo "
			<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php'>
			<script type \"text/JavaScript\">
				alert(\"Você deve estar logado para ter acesso ao painel de controle, digite seu login e senha cadastrados.\");
			</script>";
		print "<script type = 'text/javascript'> location.href = 'login.php'</script>";
	}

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
	<div id="cabecalho"></div>    
    <div id="fundocolunas">
    <div id="colunaunica">
    	<?php  
			
			$link = $_GET["link"];			
			
			$pag[1]  = "home.php";
			$pag[2]  = "index_flashgarcom.php";
			$pag[3]  = "index_caixa.php";
			$pag[4]  = "index_cozinha.php";
			$pag[5]  = "index_recepcao.php";
			$pag[6]	 = "gar_pedido.php";
			$pag[7]	 = "gar_op_pedido.php";	
			$pag[8]	 = "op_recepcao.php";
			$pag[9]	 = "cad_cliente.php";
			$pag[10] = "op_cliente.php";
			$pag[11] = "op_cozinha.php";
			$pag[12] = "logoff.php";
			$pag[13] = "cx_fechaconta.php";
			$pag[14] = "op_fechaconta.php";
			$pag[15] = "op_pratoservido.php";
			$pag[16] = "index_bar.php";
			$pag[17] = "op_bar.php";
			$pag[18] = "index_flashgarpedido.php";
			$pag[19] = "op_flashgarpedido.php";
			$pag[20] = "cx_fechadia.php";
			$pag[21] = "op_fechadia.php";
			
			if (!empty ($link)) //Se a variavel link n&atilde;o estiver vazia
			{
				if (file_exists($pag[$link])) //se o arquivo existir 
				{
					include $pag[$link]; // inclua o arquivo
				}
				else
				{
					
					include "home.php";
				}
			}
			else
			{
				include "home.php";
			}			
	
		?>
    </div>    
    </div>
    <div id="rodape">
 		The Underground Pub&copy;2012 Todos os direitos reservados
   	<div> 
</div>
</body>
</html>
