<?php
	$txt_busca = $_POST["txt_busca"];
?>
<div id="boxrecepcao">
<div id="imggarcom"><img src="upadmin/imagens/icorecepcao.jpg" width="80" height="80" /></div>
<div class="titulos">Recep&ccedil;&atilde;o: </div>
<div class="nomefunc"><?php echo $_SESSION["nomefuncionario"]; ?></div>
<a href="index.php?link=12">Sair do Painel</a>
</div>
<div id="cli_preco">
	Valor da Entrada
    <?php
		$sqlent = "SELECT * FROM valorentrada ORDER BY id_ent DESC";
		$qryent = mysql_query($sqlent);
		$linhaent = mysql_fetch_assoc($qryent);
		
		$valorentrada = $linhaent[valor];
	?>
	<div class="precoent">R$ <?php echo $valorentrada; ?></div>
</div>
<div id="cli_busca">
	Buscar Cliente:
    <form action="index.php?link=5" method="post" enctype="multipart/form-data" name="form1" id="form1">    	
    	<input name="txt_busca" type="text" id="txt_busca" size="20" style="font-size:20px; padding-bottom:2px;" />
        <br />
        <input type="submit" name="Submit" value=" Buscar Cliente " style="font-size:18px" />
    </form> 
</div>                  
<form action="index.php?link=8" method="post" enctype="multipart/form-data" name="form1" id="form1">
<div id="listclirecep">
	<div class="titrecep">Clientes</div>
    <?php
	
	$sqlcli = "SELECT * FROM cliente WHERE nome_cliente LIKE '%$txt_busca%' OR cel_cliente LIKE '%$txt_busca%' OR email_cli LIKE '%$txt_busca%' ORDER BY nome_cliente ASC ";
	$qrycli = mysql_query($sqlcli);
	while ($linhacli = mysql_fetch_array($qrycli)){	
	
	$sqlped = "SELECT * FROM pedido WHERE $linhacli[id_cliente] = id_cli";
	$qryped = mysql_query($sqlped);
	$linhaped = mysql_fetch_assoc($qryped);

	if($linhaped[id_cli] == ""){
		if($cont == "0"){
	?> 
    <div class="clirecep"> 
    <input class="checkbox" name="idclientelivre" id="idclientelivre" type="radio" value="<?php echo $linhacli[id_cliente]; ?>" />
	<?php echo $linhacli[nome_cliente]?>
    </div>
    <?php
		$cont = "1";
			}else{
	?>	
    <div class="clirecep2"> 
    <input class="checkbox" name="idclientelivre" id="idclientelivre" type="radio" value="<?php echo $linhacli[id_cliente]; ?>" />
	<?php echo $linhacli[nome_cliente]?>
    </div>	
	<?php	
		$cont = "0";
			}
		}	
	}	
	 ?>	
</div>
<div id="btnewclirecep"><a href="index.php?link=9"><img src="imagens/bot_newcliente.jpg" width="200" height="50" /></div></a>
<div id="codcardrecep">
	<div class="titcardrecep">Cart&atilde;o:</div>
    <div class="cardrecep">
    C&oacute;digo do Cart&atilde;o: <input name="cod_cartao" type="text" id="cod_cartao" value="" size="5" style="font-size:30px;" />
    </div>
</div>    
<div id="botaocardok">
<input type="submit" name="Submit" value="    Selecionar    " style="font-size:20px;" />
</div>