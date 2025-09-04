<?php
include "conexao.php";

$acao = $_POST["acao"];
$id = $_POST["id"];

$codigo_cartao 		= $_POST["txt_codigo_cartao"];

if ($acao == "Cadastrar"){

$sql= "INSERT INTO cartao (codigo_cartao) VALUES ('$codigo_cartao')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=11'</script>";
}

if ($acao==Alterar){

	$sql = "UPDATE cartao SET
	codigo_cartao 			= '$codigo_cartao' 
	WHERE id_cartao 		= '$id' ";
	mysql_query($sql) or die ("Erro:005 - Os dados não foram alterados");
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=11'</script>";
}

if ($acao == Excluir){

	$sql = "DELETE FROM cartao WHERE id_cartao = '$id' ";
	mysql_query($sql);
	
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=11'</script>";

}

?>