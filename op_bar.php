<?php
include "conexao.php";
$idconsumo		= $_POST["idconsumo"];

	$sql = "UPDATE consumo SET
	id_status 				= 2 
	WHERE id_consumo	 	= '$idconsumo' ";
	mysql_query($sql) or die ("Erro:005 - Os dados Mesa não foram alterados");
	
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=16'</script>";
	
?>
