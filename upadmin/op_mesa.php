<?php
include "conexao.php";

$acao = $_POST["acao"];
$id = $_POST["id"];

$num_mesa 		= $_POST["txt_num_mesa"];

if ($acao == "Cadastrar"){

$sql= "INSERT INTO mesa (num_mesa) VALUES ('$num_mesa')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=14'</script>";
}

if ($acao==Alterar){

	$sql = "UPDATE mesa SET
	num_mesa	 			= '$num_mesa' 
	WHERE id_mesa 		= '$id' ";
	mysql_query($sql) or die ("Erro:005 - Os dados não foram alterados");
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=14'</script>";
}

if ($acao == Excluir){

	$sql = "DELETE FROM mesa WHERE id_mesa = '$id' ";
	mysql_query($sql);
	
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=14'</script>";

}

?>