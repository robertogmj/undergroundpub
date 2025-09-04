<?php
include "conexao.php";

$acao = $_POST["acao"];
$id = $_POST["id"];

$nome_cliente 		= $_POST["txt_nome_cliente"];
$cel_cliente 		= $_POST["txt_cel_cliente"];

if ($acao == "Cadastrar"){

$sql= "INSERT INTO cliente (nome_cliente, cel_cliente) VALUES ('$nome_cliente', '$cel_cliente')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=5'</script>";
}

if ($acao==Alterar){

	$sql = "UPDATE cliente SET
	nome_cliente 			= '$nome_cliente'		,
	cel_cliente 			= '$cel_cliente' 
	WHERE id_cliente 		= '$id' ";
	mysql_query($sql) or die ("Erro:005 - Os dados não foram alterados");
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=5'</script>";
}

if ($acao == Excluir){

	$sql = "DELETE FROM cliente WHERE id_cliente = '$id' ";
	mysql_query($sql);
	
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=5'</script>";

}

?>