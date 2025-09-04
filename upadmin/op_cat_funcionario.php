<?php
include "conexao.php";

$acao = $_POST["acao"];
$id = $_POST["id"];

$funcao_funcionario 		= $_POST["txt_funcao_funcionario"];

if ($acao == "Cadastrar"){

$sql= "INSERT INTO funcionario_cats (funcao_funcionario) VALUES ('$funcao_funcionario')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=9'</script>";
}

if ($acao==Alterar){

	$sql = "UPDATE funcionario_cats SET
	funcao_funcionario 			= '$funcao_funcionario' 
	WHERE id_cat_funcionario 		= '$id' ";
	mysql_query($sql) or die ("Erro:005 - Os dados não foram alterados");
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=9'</script>";
}

if ($acao == Excluir){

	$sql = "DELETE FROM funcionario_cats WHERE id_cat_funcionario = '$id' ";
	mysql_query($sql);
	
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=9'</script>";

}

?>