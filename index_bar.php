<div id="boxnomeatendente">
<div id="imggarcom"><img src="upadmin/imagens/icobar.jpg" width="80" height="80" /></div>
<div class="titulos">Bar: </div>
<div class="nomefunc"><?php echo $_SESSION["nomefuncionario"]; ?></div>
</div>
<div id="boxpedidos">
<form action="index.php?link=17" method="post" enctype="multipart/form-data" name="form1" id="form1">
	<div class="tit_mesa">Drinks Pedidos: </div>
       	<?php
        $sql = "SELECT * FROM consumo WHERE id_status = 1 ORDER BY id_produto DESC";
		$qry = mysql_query($sql);
		while ($linha = mysql_fetch_array($qry)){	
			$sqlpro = "SELECT * FROM produtos WHERE $linha[id_produto] = id_produto AND id_catproduto = 2 ORDER BY id_produto ASC";
			$qrypro = mysql_query($sqlpro);
			$linhapro = mysql_fetch_assoc($qrypro);
			
			if($linhapro[id_produto] != ""){	
		?>
        <div id="listpedcoz">
		<input name="idconsumo" id="idconsumo" type="radio" value="<?php echo $linha[id_consumo]; ?>" />
		<?php echo $linhapro[nome_produto]?></div>
        <?php } ?>  
        <?php
        	$sqlpro = "SELECT * FROM produtos WHERE $linha[id_produto] = id_produto AND id_catproduto = 6 ORDER BY id_produto ASC";
			$qrypro = mysql_query($sqlpro);
			$linhapro = mysql_fetch_assoc($qrypro);
			
			if($linhapro[id_produto] != ""){	
		?>
        <div id="listpedcoz">
		<input name="idconsumo" id="idconsumo" type="radio" value="<?php echo $linha[id_consumo]; ?>" />
		<?php echo $linhapro[nome_produto]?></div>
        <?php }  ?> 
        <?php
        $sqlpro = "SELECT * FROM produtos WHERE $linha[id_produto] = id_produto AND id_catproduto = 7 ORDER BY id_produto ASC";
			$qrypro = mysql_query($sqlpro);
			$linhapro = mysql_fetch_assoc($qrypro);
			
			if($linhapro[id_produto] != ""){	
		?>
        <div id="listpedcoz">
		<input name="idconsumo" id="idconsumo" type="radio" value="<?php echo $linha[id_consumo]; ?>" />
		<?php echo $linhapro[nome_produto]?></div>        
        <?php } } ?>           
</div>
<div id="botaook">
	<input type="submit" name="Submit" value="Prato Pronto" />
</div> 
</form>
<a href="index.php?link=12">Sair do Painel</a>