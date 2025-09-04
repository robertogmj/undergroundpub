<?php
include "conexao.php";
$id			= $_GET["id"];
?>
<?php
	$sqlped = "SELECT * FROM pedido WHERE $id = id_pedido";
	$qryped = mysql_query($sqlped);
	$linhaped = mysql_fetch_assoc($qryped);
	
	$sqlcode = "SELECT * FROM cartao WHERE id_cartao = $linhaped[id_card] ";
	$qrycode = mysql_query($sqlcode);
	$linhacode = mysql_fetch_assoc($qrycode);

	$sqlmesa = "SELECT * FROM mesa WHERE $linhaped[id_mesa] = id_mesa";
	$qrymesa = mysql_query($sqlmesa);
	$linhamesa = mysql_fetch_assoc($qrymesa);
	
	$sqlcli = "SELECT * FROM cliente WHERE $linhaped[id_cli] = id_cliente";
	$qrycli = mysql_query($sqlcli);
	$linhacli = mysql_fetch_assoc($qrycli);
?>	
<div id="boxtopogar">
<div id="imgpedgar"><img src="upadmin/imagens/icocaixa.jpg" width="50" height="50" /></div>
<div class="nomegar"><strong>Caixa:</strong> <?php echo $_SESSION["nomefuncionario"]; ?></div>
<div class="nomegar"><strong>Cartao:</strong> <?php echo "$linhacode[codigo_cartao]"; ?></div>
<div class="nomegar"><strong>Mesa:</strong> <?php echo "$linhamesa[num_mesa]"; ?></div><br />
<div class="nomegar"><strong>Cliente:</strong> <?php echo "$linhacli[nome_cliente]"; ?></div>
<div class="nomegar"><a href="index.php?link=3"><strong>Voltar</strong></a></div>
</div>
<div id="garopttop">
	FECHAMENTO PEDIDO
</div>
<div id="listconta">
	<div class="titgar">Total Conta</div>
    <table width="570" border="0" align="center">
  		<tr>
    	<td width="400"><strong>Produto</strong></td>
    	<td width="30" align="right"><strong>Qtd</strong></td>
    	<td width="70" align="right"><strong>Valor Unit</strong></td>
    	<td width="70" align="right"><strong>Subtotal</strong></td>
  		</tr>
    <?php
	$totalconta = 0;
	$sql = "SELECT * FROM consumo WHERE id_pedido = $linhaped[id_pedido] ORDER BY id_consumo ASC";
	$qry = mysql_query($sql);
	while ($linha = mysql_fetch_array($qry)){
		$sqlpro = "SELECT * FROM produtos WHERE $linha[id_produto] = id_produto";
		$qrypro = mysql_query($sqlpro);
		$linhapro = mysql_fetch_assoc($qrypro);
		
	$contasubtotal = $linha[valor_produto] * $linha[qtd_produto];
		
	?>    
  <tr>
    <td><?php echo $linhapro[nome_produto]?></td>
    <td align="right"><?php echo $linha[qtd_produto]; ?></td>
    <td align="right"><?php echo $linha[valor_produto]; ?></td>
    <td align="right"><?php echo number_format($contasubtotal,2,',','.'); ?></td>
  </tr>
    <?php 	
	$totalconta = $totalconta + $contasubtotal;
	} ?>
  </table>  
	<div id="totalconta">Total da Conta: R$<?php echo number_format($totalconta,2,',','.'); ?></div>
</div>
<div id="botaook">
<form action="index.php?link=14" method="post" enctype="multipart/form-data" name="form1" id="form1">
<input name="id_pedido" type="hidden" id="id_pedido" value="<?php echo $linhaped[id_pedido]; ?>" />
<input name="id_cartao" type="hidden" id="id_cartao" value="<?php echo $linhacode[id_cartao]; ?>" />
<input name="id_mesa" type="hidden" id="id_mesa" value="<?php echo $linhamesa[id_mesa]; ?>" />
<input name="id_cliente" type="hidden" id="id_cliente" value="<?php echo $linhacli[id_cliente]; ?>" />
<input name="id_func" type="hidden" id="id_func" value="<?php echo $linhaped[id_func]; ?>" />
<input name="id_totalconta" type="hidden" id="id_totalconta" value="<?php echo $totalconta; ?>" />
<input type="submit" name="Submit" value="Fechar Conta" />
</form>
</div>