<?php
include "conexao.php";

$acao = $_POST["acao"];
$id = $_POST["id"];

$nome_funcionario 		= $_POST["txt_nome_funcionario"];
$login_funcionario 		= $_POST["txt_login_funcionario"];
$senha_funcionario 		= $_POST["txt_senha_funcionario"];
$cat_funcionario 		= $_POST["txt_cat_funcionario"];

if ($acao == "Cadastrar"){

$sql= "INSERT INTO funcionario (nome_funcionario, id_cat_funcionario, login, senha) VALUES ('$nome_funcionario', '$cat_funcionario', '$login_funcionario', '$senha_funcionario')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=7'</script>";
}

if ($acao==Alterar){

	$sql = "UPDATE funcionario SET
	nome_funcionario 			= '$nome_funcionario'		,
	id_cat_funcionario 			= '$cat_funcionario' 		,
	login			 			= '$login_funcionario'		,
	senha			 			= '$senha_funcionario' 
	WHERE id_funcionario 		= '$id' ";
	mysql_query($sql) or die ("Erro:005 - Os dados não foram alterados");
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=7'</script>";
}

if ($acao == Excluir){

	$sql = "DELETE FROM funcionario WHERE id_funcionario = '$id' ";
	mysql_query($sql);
	
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=7'</script>";

}

?>