<?php
	$txt_busca = $_POST["txt_busca"];
?>
<div id="boxrecepcao">
<div id="imggarcom"><img src="upadmin/imagens/icorecepcao.jpg" width="80" height="80" /></div>
<div class="titulos">Recep&ccedil;&atilde;o: </div>
<div class="nomefunc"><?php echo $_SESSION["nomefuncionario"]; ?></div>
<?php echo $txt_busca; ?>
<a href="index.php?link=12">Sair do Painel</a>
</div>
<div id="cli_busca">
	Buscar Cliente
	<form action="index.php?link=5" method="POST" name="form1" id="form1">
    	<input name="txt_busca" type="text" id="txt_busca" size="20" />
        <br />
        <input type="button" value="Buscar" />
    </form> 
</div>                  
<form action="index.php?link=8" method="post" enctype="multipart/form-data" name="form1" id="form1">
<div id="listclirecep">
	<div class="titrecep">Clientes</div>
    <?php
	
	$sqlcli = "SELECT * FROM cliente ORDER BY nome_cliente ASC ";
	$qrycli = mysql_query($sqlcli);
	while ($linhacli = mysql_fetch_array($qrycli)){	
	
	$sqlped = "SELECT * FROM pedido WHERE $linhacli[id_cliente] = id_cli";
	$qryped = mysql_query($sqlped);
	$linhaped = mysql_fetch_assoc($qryped);

	if($linhaped[id_cli] == ""){
	?> 
    <div class="clirecep"> 
    <input name="idclientelivre" id="idclientelivre" type="radio" value="<?php echo $linhacli[id_cliente]; ?>" />
	<?php echo $linhacli[nome_cliente]?>
    </div>
    <?php
    	}
	}	
	 ?>	
</div>
<div id="btnewclirecep"><a href="index.php?link=9"><img src="imagens/bot_newcliente.jpg" /></div></a>
<div id="codcardrecep">
	<div class="titrecep">Cart&atilde;o:</div>
    <div class="clirecep">
    C&oacute;digo do Cart&atilde;o: <input name="cod_cartao" type="text" id="cod_cartao" value="" size="40" />
    </div>
</div>    
<div id="botaook">
<input type="submit" name="Submit" value="Selecionar" />
</div>