<div id="topolistitem">Detalhamento da Conta</div>
<?php

session_start();

include "conexao.php";

$id		= $_GET["id"];

$sql = "SELECT *, DATE_FORMAT(fechado, '%d/%m/%Y') AS fechado FROM pedidofechado WHERE $id = id_fechado";

$qry = mysql_query($sql);
$linha = mysql_fetch_assoc($qry)
?>
<div id="detalhediv">
<?php
$sqlcard = "SELECT * FROM cartao WHERE $linha[id_card] = id_cartao";
$qrycard = mysql_query($sqlcard);
$linhacard = mysql_fetch_assoc($qrycard)
?>
<?php
$sqlmesa = "SELECT * FROM mesa WHERE $linha[id_mesa] = id_mesa";
$qrymesa = mysql_query($sqlmesa);
$linhamesa = mysql_fetch_assoc($qrymesa)
?>
<div id="txtlistitem"><strong>Pedido:</strong> <?php echo $linha[id_pedido]; ?> | <strong>N&deg; Cart&atilde;o:</strong> <?php echo $linhacard[codigo_cartao]; ?> | <strong>N&deg; Mesa:</strong> <?php echo $linhamesa[num_mesa]; ?></div>
<?php
$sqlcli = "SELECT * FROM cliente WHERE $linha[id_cli] = id_cliente";
$qrycli = mysql_query($sqlcli);
$linhacli = mysql_fetch_assoc($qrycli)
?>
<div id="detacli"><strong>Cliente:</strong> <?php echo $linhacli[nome_cliente]; ?></div>

<div id="detacons">
<table width="435" border="0" cellspacing="0" cellpadding="0">
  	<tr>
    	<td align="left"><strong>Consumo</strong></td>
    	<td align="right"><strong>Valor</strong></td>
	</tr>
<?php
$sqlcons = "SELECT * FROM consumofechado WHERE $linha[id_pedido] = id_pedido  ORDER BY id_consumo ASC";
$qrycons = mysql_query($sqlcons);
while ($linhacons = mysql_fetch_array($qrycons)){

	$sqlprod = "SELECT * FROM produtos WHERE $linhacons[id_produto] = id_produto";
	$qryprod = mysql_query($sqlprod);
	$linhaprod = mysql_fetch_assoc($qryprod)
?>
	<tr>
		<td align="left"><?php echo $linhaprod[nome_produto]; ?></td>
	    <td align="right">R$ <?php echo number_format($linhacons[valor_produto],2,',','.'); ?></td>
	</tr>  
<?php } ?>
</table>
</div>
<div id="detatotal"><strong>Total Conta:</strong> R$ <?php echo number_format($linha[totalconta],2,',','.'); ?></div>
<?php
$sqlfunc = "SELECT * FROM funcionario WHERE $linha[id_func] = id_funcionario";
$qryfunc = mysql_query($sqlfunc);
$linhafunc = mysql_fetch_assoc($qryfunc)
?>
<?php
$sqlcaixa = "SELECT * FROM funcionario WHERE $linha[id_caixa] = id_funcionario";
$qrycaixa = mysql_query($sqlcaixa);
$linhacaixa = mysql_fetch_assoc($qrycaixa)
?>
<div id="txtlistitem"> <strong>Gar&ccedil;om:</strong> <?php echo $linhafunc[nome_funcionario]; ?> | <strong>Caixa:</strong> <?php echo $linhacaixa[nome_funcionario]; ?></div>
<div id="txtlistitem"><strong>Fechada em:</strong> <?php echo $linha[fechado]; ?></div>
</div>
