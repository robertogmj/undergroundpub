<div id="boxnomeatendente">
<div id="imggarcom"><img src="upadmin/imagens/icogarcom.jpg" width="80" height="80" /></div>
<div class="titulos">Gar&ccedil;om: </div>
<div class="nomefunc"><?php echo $_SESSION["nomefuncionario"]; ?></div>
</div>
<div id="boxflashpedidos">
DIGITE O NUMERO DO CARTAO E A MESA:
	<form action="index.php?link=18" method="post" enctype="multipart/form-data" name="form1" id="form1">    	
    	<input name="txt_card" type="text" id="txt_card" size="50" />
        <input name="txt_mesa" type="text" id="txt_mesa" size="10" />
        <br />
        <input type="submit" name="Submit" value="Entrar" />
    </form>
</div>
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
        
        if($_SESSION["nomefuncionario"] != $linhafunc[nome_funcionario]){ 
			 $sqlpr = "SELECT * FROM produtos WHERE $linhapp[id_produto] = id_produto";
			 $qrypr = mysql_query($sqlpr);
	     	 $linhapr = mysql_fetch_assoc($qrypr);	
				?>                                           
    			<input name="idpratofim" id="idpratofim" type="radio" value="<?php echo $linhapp[id_consumo]; ?>" />
                <strong>QTD: </strong><?php echo $linhapp[qtd_produto]?> 
				<strong>Prato:</strong>
				<?php echo $linhapr[nome_produto]; ?>
            
			<?php
            $sqltab = "SELECT * FROM mesa WHERE $linhaped[id_mesa] = id_mesa";
			$qrytab = mysql_query($sqltab);
	     	$linhatab = mysql_fetch_assoc($qrytab);
			?>
                                
                <strong>Mesa:</strong>
				<?php echo $linhatab[num_mesa]; ?>
				
			<strong>Cartão:</strong>
				<?php echo $linhaped[id_card]; ?>
            <br/>
    	
		<?php } } ?> 
</div> 
<div id="botaook">       
     <input type="submit" name="Submit" value="Prato Servido" /> 
</div>
</form>
<a href="index.php?link=12">Sair do Painel</a>