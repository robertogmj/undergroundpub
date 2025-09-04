<?php
include "conexao.php";
$idf	= $_GET["idf"];
$diahoje = date("Y/m/d H:i:s");

?>
<?php
	
	$sqlpeds = "SELECT * FROM pedidofechado WHERE id_caixa = $idf AND status != 'F' ";
	$qrypeds = mysql_query($sqlpeds);

?>	
<div id="boxtopogar">
<div id="imgpedgar"><img src="upadmin/imagens/icocaixa.jpg" width="50" height="50" /></div>
<div class="nomegar"><strong>Caixa:</strong> <?php echo $_SESSION["nomefuncionario"]; ?></div>
<div class="nomegar"><strong>Data atual:</strong> <?php echo "$diahoje"; ?></div>
<div class="nomegar"><a href="index.php?link=3"><strong>Voltar</strong></a></div>
</div>
<div id="garopttop">
	FECHAMENTO CAIXA DIARIO
</div>
<div id="listconta">
    <table width="570" border="0" align="center">
  		<tr>
    	<td width="400"><strong>Cliente</strong></td>
    	<td width="30" align="right"><strong>Pedido</strong></td>
    	<td width="70" align="right"><strong>Cartao</strong></td>
    	<td width="70" align="right"><strong>Total Gasto</strong></td>
  		</tr>
    <?php
	$totalcaixa = 0;
	
	while ($linhapeds = mysql_fetch_array($qrypeds)){
	
	$idclic = $linhapeds[id_cli];
	$sqlclic = "SELECT * FROM cliente WHERE id_cliente = $idclic ";
	$qryclic = mysql_query($sqlclic);
	$linhaclic = mysql_fetch_assoc($qryclic);
	
	?>    
  <tr>
    <td><?php echo $linhaclic[nome_cliente] ?></td>
    <td align="right"><?php echo $linhapeds[id_pedido]; ?></td>
    <td align="right"><?php echo $linhapeds[id_card]; ?></td>
    <td align="right"><?php echo number_format($linhapeds[totalconta],2,',','.'); ?></td>
  </tr>
    <?php
	$subtotal = $linhapeds[totalconta];
	$totalcaixa = $totalcaixa + $subtotal;
	
	}
 ?>
  </table>  
	<div id="totalconta">Total do Caixa: R$<?php echo number_format($totalcaixa,2,',','.'); ?></div>
</div>
<div id="botaook">
<form action="index.php?link=3" method="post" enctype="multipart/form-data" name="form1" id="form1">
<input type="submit" name="Submit" value="Voltar" />
</form>
<form action="index.php?link=21&amp;idf=<?php echo"$idf"; ?>" method="post" enctype="multipart/form-data" name="form1" id="form1">
<input type="submit" name="Submit" value="Fechar Caixa do Dia" />
</form>
</div>