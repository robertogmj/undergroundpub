<?php
include "conexao.php";
$idpratofim		= $_POST["idpratofim"];

	$sql = "UPDATE consumo SET
	id_status 				= 3 
	WHERE id_consumo	 	= '$idpratofim' ";
	mysql_query($sql) or die ("Erro:005 - Os dados Mesa não foram alterados");
	
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=2'</script>";
	
?>
