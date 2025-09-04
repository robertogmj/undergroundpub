<META HTTP-EQUIV=REFRESH CONTENT= '10;URL=index.php?link=4'>
<div id="boxnomeatendente">
<div id="imggarcom"><img src="upadmin/imagens/icocozinha.jpg" width="80" height="80" /></div>
<div class="titulos">Cozinha: </div>
<div class="nomefunc"><?php echo $_SESSION["nomefuncionario"]; ?></div>
</div>
<div id="boxpedidos">
	<div class="tit_mesa">Pratos Pedidos: </div>
       	<?php
		$cont = "0";
		$sql = "SELECT * FROM consumo WHERE id_status = 1 ORDER BY id_produto DESC";
		$qry = mysql_query($sql);
		while ($linha = mysql_fetch_array($qry)){	
			$sqlpro = "SELECT * FROM produtos WHERE $linha[id_produto] = id_produto AND id_catproduto = 1 ORDER BY id_produto ASC";
			$qrypro = mysql_query($sqlpro);
			$linhapro = mysql_fetch_assoc($qrypro);
			
			if($linhapro[id_produto] != ""){	
				if($cont == 0){
		?>
        <div id="listpedcoz">
		<form action="index.php?link=11" method="post" enctype="multipart/form-data" name="form1" id="form1">
		<input name="idconsumo" class="checkbox" id="idconsumo" type="radio" value="<?php echo $linha[id_consumo]; ?>" />
		QTD: <?php echo $linha[qtd_produto]?> - <?php echo $linhapro[nome_produto] ?> - <?php echo $linhapro[descricao_produto]?>
			<input type="submit" name="Submit" value="Prato Pronto" />
		</div> 
		</form>
		<?php
			$cont = "1";
			} else{ 
		?>	
		<div id="listpedcoz2">
		<form action="index.php?link=11" method="post" enctype="multipart/form-data" name="form1" id="form1">
		<input name="idconsumo" class="checkbox" id="idconsumo" type="radio" value="<?php echo $linha[id_consumo]; ?>" />
		QTD: <?php echo $linha[qtd_produto]?> - <?php echo $linhapro[nome_produto] ?> - <?php echo $linhapro[descricao_produto]?>
			<input type="submit" name="Submit" value="Prato Pronto" />
		</div> 
		</form>
		<?php
			$cont = "0";
			}
		}	
		?>  
        <?php
        	$sqlpro = "SELECT * FROM produtos WHERE $linha[id_produto] = id_produto AND id_catproduto = 3 ORDER BY id_produto ASC";
			$qrypro = mysql_query($sqlpro);
			$linhapro = mysql_fetch_assoc($qrypro);
			
			if($linhapro[id_produto] != ""){	
				if($cont == 0){
		?>
        <div id="listpedcoz">
		<form action="index.php?link=11" method="post" enctype="multipart/form-data" name="form1" id="form1">
		<input name="idconsumo" class="checkbox" id="idconsumo" type="radio" value="<?php echo $linha[id_consumo]; ?>" />
		QTD: <?php echo $linha[qtd_produto]?> - <?php echo $linhapro[nome_produto] ?> - <?php echo $linhapro[descricao_produto]?>
			<input type="submit" name="Submit" value="Prato Pronto" />
		</div> 
		</form>
		<?php
			$cont = "1";
			} else{ 
		?>	
		<div id="listpedcoz2">
		<form action="index.php?link=11" method="post" enctype="multipart/form-data" name="form1" id="form1">
		<input name="idconsumo" class="checkbox" id="idconsumo" type="radio" value="<?php echo $linha[id_consumo]; ?>" />
		QTD: <?php echo $linha[qtd_produto]?> - <?php echo $linhapro[nome_produto] ?> - <?php echo $linhapro[descricao_produto]?>
			<input type="submit" name="Submit" value="Prato Pronto" />
		</div> 
		</form>
		<?php
			$cont = "0";
			}
		}	
		?>    
        <?php
        $sqlpro = "SELECT * FROM produtos WHERE $linha[id_produto] = id_produto AND id_catproduto = 4 ORDER BY id_produto ASC";
			$qrypro = mysql_query($sqlpro);
			$linhapro = mysql_fetch_assoc($qrypro);
			
			if($linhapro[id_produto] != ""){	
				if($cont == 0){
		?>
        <div id="listpedcoz">
		<form action="index.php?link=11" method="post" enctype="multipart/form-data" name="form1" id="form1">
		<input name="idconsumo" class="checkbox" id="idconsumo" type="radio" value="<?php echo $linha[id_consumo]; ?>" />
		QTD: <?php echo $linha[qtd_produto]?> - <?php echo $linhapro[nome_produto] ?> - <?php echo $linhapro[descricao_produto]?>
			<input type="submit" name="Submit" value="Prato Pronto" />
		</div> 
		</form>
		<?php
			$cont = "1";
			} else{ 
		?>	
		<div id="listpedcoz2">
		<form action="index.php?link=11" method="post" enctype="multipart/form-data" name="form1" id="form1">
		<input name="idconsumo" class="checkbox" id="idconsumo" type="radio" value="<?php echo $linha[id_consumo]; ?>" />
		QTD: <?php echo $linha[qtd_produto]?> - <?php echo $linhapro[nome_produto] ?> - <?php echo $linhapro[descricao_produto]?>
			<input type="submit" name="Submit" value="Prato Pronto" />
		</div> 
		</form>
		<?php
			$cont = "0";
			}
		}	
		?>     
        <?php
        $sqlpro = "SELECT * FROM produtos WHERE $linha[id_produto] = id_produto AND id_catproduto = 5 ORDER BY id_produto ASC";
			$qrypro = mysql_query($sqlpro);
			$linhapro = mysql_fetch_assoc($qrypro);
			
			if($linhapro[id_produto] != ""){	
				if($cont == 0){
		?>
        <div id="listpedcoz">
		<form action="index.php?link=11" method="post" enctype="multipart/form-data" name="form1" id="form1">
		<input name="idconsumo" class="checkbox" id="idconsumo" type="radio" value="<?php echo $linha[id_consumo]; ?>" />
		QTD: <?php echo $linha[qtd_produto]?> - <?php echo $linhapro[nome_produto] ?> - <?php echo $linhapro[descricao_produto]?>
			<input type="submit" name="Submit" value="Prato Pronto" />
		</div> 
		</form>
		<?php
			$cont = "1";
			} else{ 
		?>	
		<div id="listpedcoz2">
		<form action="index.php?link=11" method="post" enctype="multipart/form-data" name="form1" id="form1">
		<input name="idconsumo" class="checkbox" id="idconsumo" type="radio" value="<?php echo $linha[id_consumo]; ?>" />
		QTD: <?php echo $linha[qtd_produto]?> - <?php echo $linhapro[nome_produto] ?> - <?php echo $linhapro[descricao_produto]?>
			<input type="submit" name="Submit" value="Prato Pronto" />
		</div> 
		</form>
		<?php
			$cont = "0";
			}
		}	
	}
		?>             
</div>
<a href="index.php?link=12">Sair do Painel</a>