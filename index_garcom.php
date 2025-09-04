<div id="boxnomeatendente">
<div id="imggarcom"><img src="upadmin/imagens/icogarcom.jpg" width="80" height="80" /></div>
<div class="titulos">Gar&ccedil;om: </div>
<div class="nomefunc"><?php echo $_SESSION["nomefuncionario"]; ?></div>
</div>
<div id="boxmesas">
<form action="index.php?link=6" method="post" enctype="multipart/form-data" name="form1" id="form1">
	<div class="tit_mesa">Mesas: </div>
	<?php
		$sqlmesa = "SELECT * FROM mesa ORDER BY num_mesa ASC ";
		$qrymesa = mysql_query($sqlmesa);
		while ($linhamesa = mysql_fetch_array($qrymesa)){
			
		if($linhamesa[status] == "1"){	
	?>
    			<div id="listmesauso">
                <?php
                $sqluso = "SELECT * FROM pedido WHERE $linhamesa[id_mesa] = id_mesa AND status != 1 ORDER BY id_pedido ASC ";
				$qryuso = mysql_query($sqluso);
				while ($linhauso = mysql_fetch_array($qryuso)){ ?> 
                <a href="index.php?link=6&amp;id=<?php echo"$linhauso[id_pedido]"; ?>">
    			<div id="imgmesauso"><img src="upadmin/imagens/icomesa.jpg" width="30" height="30" /></div>
    			<strong>Mesa:</strong>                              
				<?php echo $linhamesa[num_mesa]; ?> </a>
                <?php } ?>
    			</div>
				<?php } else { ?>                
				<div id="listmesaliv">                
    			<input name="idmesalivre" id="idmesalivre" type="radio" value="<?php echo $linhamesa[id_mesa]; ?>" />
                <strong>Mesa:</strong>
				<?php echo $linhamesa[num_mesa]; ?>
    			</div>
		<?php	}
		} ?>  
</div>
<div id="boxclientes">
	<div class="tit_mesa">Clientes: </div>
	<?php
		$sqlpres = "SELECT * FROM pedido WHERE status != 1 ORDER BY id_pedido DESC ";
		$qrypres = mysql_query($sqlpres);
		while ($linhapres = mysql_fetch_array($qrypres)){
			
			$sqlcli = "SELECT * FROM cliente WHERE $linhapres[id_cli] = id_cliente";
			$qrycli = mysql_query($sqlcli);
			$linhacli = mysql_fetch_assoc($qrycli);	
			
			$sqlcard = "SELECT * FROM cartao WHERE $linhapres[id_card] = id_cartao";
			$qrycard = mysql_query($sqlcard);
			$linhacard = mysql_fetch_assoc($qrycard);	
			
			if($linhapres[id_mesa] == 0){
	?>
    		<div id="listmesaliv">
            <input name="idclientelivre" id="idclientelivre" type="radio" value="<?php echo $linhacli[id_cliente]; ?>" />
        	<strong>Nome:</strong>
			<?php echo $linhacli[nome_cliente]?>
            <strong>Card:</strong>
			<?php echo $linhacard[codigo_cartao]?>	
			</div>			
    <?php } else { ?>
    		<div id="listmesauso">
            <a href="index.php?link=6&amp;id=<?php echo"$linhapres[id_pedido]"; ?>">
			<div id="imgmesa"><img src="upadmin/imagens/icocliente.jpg" width="30" height="30" /></div>
        	<strong>Nome:</strong>
			<?php echo $linhacli[nome_cliente]?>
            <br />
            <strong>Card:</strong>
			<?php echo $linhacard[codigo_cartao]?>
            </a>	
			</div> 
	<?php } } ?>
</div>
<div id="botaook">
<input type="submit" name="Submit" value="Acomodar Cliente" />
</div>
</form>
<div id="boxpratopronto">
<form action="index.php?link=15" method="post" enctype="multipart/form-data" name="form1" id="form1">
	<div class="tit_mesa">Pratos Prontos: </div>
	<?php
		$sqlpp = "SELECT * FROM consumo WHERE id_status = 2 ORDER BY id_consumo DESC ";
		$qrypp = mysql_query($sqlpp);
		while ($linhapp = mysql_fetch_array($qrypp)){	
		
        $sqlped = "SELECT * FROM pedido WHERE $linhapp[id_pedido] = id_pedido AND status != 1 ORDER BY id_pedido ASC ";
		$qryped = mysql_query($sqlped);
		$linhaped = mysql_fetch_assoc($qryped);
        
        $sqlfunc = "SELECT * FROM funcionario WHERE $linhaped[id_func] = id_funcionario ";
		$qryfunc = mysql_query($sqlfunc);
		$linhafunc = mysql_fetch_assoc($qryfunc); 
         
			 $sqlpr = "SELECT * FROM produtos WHERE $linhapp[id_produto] = id_produto";
			 $qrypr = mysql_query($sqlpr);
	     	 $linhapr = mysql_fetch_assoc($qrypr);	
				?>                                           
    			<input name="idpratofim" id="idpratofim" type="radio" value="<?php echo $linhapp[id_consumo]; ?>" />
                <strong>Prato:</strong>
				<?php echo $linhapr[nome_produto]; ?>
            
			<?php
            $sqltab = "SELECT * FROM mesa WHERE $linhaped[id_mesa] = id_mesa";
			$qrytab = mysql_query($sqltab);
	     	$linhatab = mysql_fetch_assoc($qrytab);
			?>
                                
                <strong>Mesa:</strong>
				<?php echo $linhatab[num_mesa]; ?>
                <br/>
    	
		<?php } 
		
		echo "Aqui";
		?>
</div> 
<div id="botaook">
     <input type="submit" name="Submit" value="Prato Servido" /> 
</div>
</form>

<a href="index.php?link=12">Sair do Painel</a>