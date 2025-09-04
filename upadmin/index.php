<?php
	include "conexao.php";
	
	session_start();

	if (!isset($_SESSION["txt_admin"])) 
	{
  		print "<script type = 'text/javascript'> location.href = 'login.php'</script>";
	}
	if (!isset($_SESSION[admin]))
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
    <div id="colunadir">
    	<?php  
			
			$link = $_GET["link"];			
			
			$pag[1] = "home.php";
			$pag[2] = "cad_produto.php";
			$pag[3] = "list_produto.php";
			$pag[4] = "cad_cliente.php";
			$pag[5] = "list_cliente.php";
			$pag[6] = "cad_funcionario.php";
			$pag[7] = "list_funcionario.php";
			$pag[8] = "cad_cat_funcionario.php";
			$pag[9] = "list_cat_funcionario.php";
			$pag[10] = "cad_cartao.php";
			$pag[11] = "list_cartao.php";
			$pag[12] = "logoff.php";
			$pag[13] = "cad_mesa.php";
			$pag[14] = "list_mesa.php";
			$pag[15] = "list_caixa.php";
			$pag[16] = "detalhe_conta.php";
			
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
    <div id="colunaesq">
		<div id="menuoptions"><a href="index.php"><img src="imagens/bot_home_azul.jpg" border="0"/></a></div>
        <div id="menuoptions"><img src="imagens/bot_financeiro.jpg" border="0"/></div>
        <div id="menuoptions"><a href="index.php?link=15"><img src="imagens/bot_caixa.jpg" border="0"/></a></div>
        <div id="menuoptions"><img src="imagens/bot_produtos.jpg" border="0"/></div>
        <div id="menuoptions"><a href="index.php?link=2"><img src="imagens/bot_cadastra.jpg" border="0"/></a></div>
        <div id="menuoptions"><a href="index.php?link=3"><img src="imagens/bot_exibir.jpg" border="0"/></a></div>
        <div id="menuoptions"><img src="imagens/bot_cartoes.jpg" border="0"/></div>
        <div id="menuoptions"><a href="index.php?link=10"><img src="imagens/bot_cadastra.jpg" border="0"/></a></div>
        <div id="menuoptions"><a href="index.php?link=11"><img src="imagens/bot_exibir.jpg" border="0"/></a></div>
        <div id="menuoptions"><img src="imagens/bot_mesas.jpg" border="0"/></div>
        <div id="menuoptions"><a href="index.php?link=13"><img src="imagens/bot_cadastra.jpg" border="0"/></a></div>
        <div id="menuoptions"><a href="index.php?link=14"><img src="imagens/bot_exibir.jpg" border="0"/></a></div>
        <div id="menuoptions"><img src="imagens/bot_clientes.jpg" border="0"/></div>
        <div id="menuoptions"><a href="index.php?link=4"><img src="imagens/bot_cadastra.jpg" border="0"/></a></div>
        <div id="menuoptions"><a href="index.php?link=5"><img src="imagens/bot_exibir.jpg" border="0"/></a></div>
        <div id="menuoptions"><img src="imagens/bot_funcionarios.jpg" border="0"/></div>
        <div id="menuoptions"><a href="index.php?link=6"><img src="imagens/bot_cadastra.jpg" border="0"/></a></div>
        <div id="menuoptions"><a href="index.php?link=7"><img src="imagens/bot_exibir.jpg" border="0"/></a></div>
        <div id="menuoptions"><img src="imagens/bot_funcoes.jpg" border="0"/></div>
        <div id="menuoptions"><a href="index.php?link=8"><img src="imagens/bot_cadastra.jpg" border="0"/></a></div>
        <div id="menuoptions"><a href="index.php?link=9"><img src="imagens/bot_exibir.jpg" border="0"/></a></div>         
        <div id="menuoptions"><a href="index.php?link=12"><strong>Sair do Painel</strong></a></div>      
    </div>
    </div>
    <div id="rodape">
 		The Underground Pub&copy;2012 Todos os direitos reservados
   	<div> 
</div>
</body>
</html>
