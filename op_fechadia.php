<?php
include "conexao.php";
$idf	= $_GET["idf"];
?>

<?php
	
	$sqlfecped = "UPDATE pedidofechado SET	
	status		= 'F' 
	WHERE id_caixa = $idf AND status != 'F' ";
	mysql_query($sqlfecped) or die ("Erro:005 - Os dados não foram alterados");
	
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=3'</script>";
	
?>
