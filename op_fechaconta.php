<?php
include "conexao.php";
$id_pedido		= $_POST["id_pedido"];
$id_cartao 		= $_POST["id_cartao"];
$id_mesa 		= $_POST["id_mesa"];
$id_cliente		= $_POST["id_cliente"];
$id_totalconta	= $_POST["id_totalconta"];
$id_func		= $_POST["id_func"];
$id_caixa		= $_SESSION["idfuncionario"];

$diafechado = date("Y/m/d H:i:s");

	$sql = "SELECT * FROM consumo WHERE id_pedido = $id_pedido ORDER BY id_consumo ASC";
	$qry = mysql_query($sql);
	while ($linha = mysql_fetch_array($qry)){
		$sqlpro = "SELECT * FROM produtos WHERE $linha[id_produto] = id_produto";
		$qrypro = mysql_query($sqlpro);
		$linhapro = mysql_fetch_assoc($qrypro);
		
	$sqlmesa = "UPDATE mesa SET
	status		 		=  '0'  
	WHERE id_mesa 	= '$id_mesa' ";
	mysql_query($sqlmesa) or die ("Erro:005 - Os dados Mesa não foram alterados");
	
	$sqlconsumo = "INSERT INTO consumofechado (id_pedido, id_produto, valor_produto) VALUES ('$id_pedido', '$linha[id_produto]', '$linha[valor_produto]')";
	mysql_query($sqlconsumo) or die ("Erro 03 Nao foram inseridos os dados");
	}
	
	$sqlconta = "INSERT INTO pedidofechado (id_pedido, id_card, id_cli, id_mesa, id_func, totalconta, fechado, id_caixa) VALUES ('$id_pedido', '$id_cartao', '$id_cliente', '$id_mesa', '$id_func', '$id_totalconta', '$diafechado', '$id_caixa')";
	mysql_query($sqlconta) or die ("Erro 03 Nao foram inseridos os dados");
	
	$sqldelped = "DELETE FROM pedido WHERE id_pedido = '$id_pedido' ";
	mysql_query($sqldelped);
	
	$sqldelcons = "DELETE FROM consumo WHERE id_pedido = '$id_pedido' ";
	mysql_query($sqldelcons);
	
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=3'</script>";
?>
