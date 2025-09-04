<div id="boxnomeatendente">
<div id="imggarcom"><img src="upadmin/imagens/icocaixa.jpg" width="80" height="80" /></div>
<div class="titulos">Caixa: </div>
<div class="nomefunc"><?php echo $_SESSION["nomefuncionario"]; ?></div>
<?php
	
	$id_caixa = $_SESSION["idfuncionario"];

	$sqlfunc = "SELECT * FROM funcionario WHERE $id_caixa = id_funcionario";
	$qryfunc = mysql_query($sqlfunc);
	$linhafunc = mysql_fetch_assoc($qryfunc);

?>
</div>
<div id="boxmesas">
<form action="index.php?link=6" method="post" enctype="multipart/form-data" name="form1" id="form1">
	<div class="tit_mesa">Cartoes: </div>
	<?php
		$sqlpres = "SELECT * FROM pedido ORDER BY id_pedido ASC ";
		$qrypres = mysql_query($sqlpres);
		while ($linhapres = mysql_fetch_array($qrypres)){
			$sqlcd = "SELECT * FROM cartao WHERE $linhapres[id_card] = id_cartao ORDER BY codigo_cartao DESC ";
			$qrycd = mysql_query($sqlcd);
			while ($linhacd = mysql_fetch_array($qrycd)){	
			
	?>
    		<div id="listmesa">
            <a href="index.php?link=13&amp;id=<?php echo"$linhapres[id_pedido]"; ?>">
			<div id="imgmesa"><img src="upadmin/imagens/icocliente.jpg" width="30" height="30" /></div>
        	<strong>Cartao:</strong>
			<?php echo $linhacd[codigo_cartao]?>
            </a>	
			</div> 
    <?php } } ?>	
</div>
<div id="boxclientes">
	<div class="tit_mesa">Clientes: </div>
	<?php
		$sqlpres = "SELECT * FROM pedido ORDER BY id_pedido ASC ";
		$qrypres = mysql_query($sqlpres);
		while ($linhapres = mysql_fetch_array($qrypres)){
			$sqlcli = "SELECT * FROM cliente WHERE $linhapres[id_cli] = id_cliente ORDER BY nome_cliente DESC ";
			$qrycli = mysql_query($sqlcli);
			while ($linhacli = mysql_fetch_array($qrycli)){	
			
	?>
    		<div id="listmesa">
            <a href="index.php?link=13&amp;id=<?php echo"$linhapres[id_pedido]"; ?>">
			<div id="imgmesa"><img src="upadmin/imagens/icocliente.jpg" width="30" height="30" /></div>
        	<strong>Nome:</strong>
			<?php echo $linhacli[nome_cliente]?>
            </a>	
			</div> 
    <?php } } ?>		
</div>
<div id="boxbtfechamento"><a href="index.php?link=20&amp;idf=<?php echo"$linhafunc[id_funcionario]"; ?>"><img src="imagens/bot_fechacaixa.jpg" border="0" /></a></div>
<a href="index.php?link=12">Sair do Painel</a>