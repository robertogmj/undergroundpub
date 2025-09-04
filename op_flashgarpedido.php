<?php
include "conexao.php";
$txt_card			 	= $_POST["txt_card"];
$txt_mesa			 	= $_POST["txt_mesa"];
$txt_qtd				= $_POST["txt_qtd"];
$txt_prato				= $_POST["txt_prato"];
$nomefuncionario		= $_SESSION["nomefuncionario"];

	$sqlcard = "SELECT * FROM cartao WHERE codigo_cartao = $txt_card ";
	$qrycard = mysql_query($sqlcard);
	$linhacard = mysql_fetch_assoc($qrycard);
	$idcard = $linhacard[id_cartao];
	
	$sqlped = "SELECT * FROM pedido WHERE $linhacard[id_cartao] = id_card";
	$qryped = mysql_query($sqlped);
	$linhaped = mysql_fetch_assoc($qryped);
	$idped = $linhaped[id_pedido];
	$idpedfunc = $linhaped[id_func];
	
	$sqlprod = "SELECT * FROM produtos WHERE $txt_prato = id_produto";
	$qryprod = mysql_query($sqlprod);
	$linhaprod = mysql_fetch_assoc($qryprod);
	$idprod = $linhaprod[id_produto];
	$valorprato = $linhaprod[valor_produto];
	
	if($txt_mesa != ""){
		$sqlmesa = "SELECT * FROM mesa WHERE $txt_mesa = num_mesa";
		$qrymesa = mysql_query($sqlmesa);
		$linhamesa = mysql_fetch_assoc($qrymesa);
		$idmesa = $linhamesa[id_mesa];
		
		$sql = "UPDATE pedido SET
		id_mesa		 		= '$idmesa' 
		WHERE id_pedido		= '$idped' ";
		mysql_query($sql) or die ("Erro:005 - Os dados Pedidos não foram alterados");	
	}
	echo $idpedfunc;
	/*** VERIFICAR ERRO AO ENVIAR ID FUNCIONARIO
	if($idpedfunc == "0"){
		$sqlfunc = "SELECT * FROM funcionario WHERE $nomefuncionario = nome_funcionario";
		$qryfunc = mysql_query($sqlfunc);
		$linhafunc = mysql_fetch_assoc($qryfunc);
		$idfunc = $linhafunc[id_funcionario];
		
		$sqlupfunc = "UPDATE pedido SET
		id_func 			= '$idfunc'
		WHERE id_pedido 	= '$idped' ";
		mysql_query($sqlupfunc) or die ("Erro:005 - Os dados Pedidos não foram alterados");		
	}
	***/
	$sqlcons= "INSERT INTO consumo (id_pedido, id_produto, valor_produto, qtd_produto, id_status) VALUES ('$idped', '$txt_prato', '$valorprato', '$txt_qtd', '1')";
	mysql_query($sqlcons) or die ("Erro 03 Nao foram inseridos os dados");
		
echo "<script type = 'text/javascript'> location.href = 'index.php?link=2'</script>";

?>