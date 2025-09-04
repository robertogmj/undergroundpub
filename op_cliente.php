<?php
include "conexao.php";

$nome_cliente 		= $_POST["txt_nome_cliente"];
$cel_cliente 		= $_POST["txt_cel_cliente"];
$nasc_cliente 		= $_POST["txt_nasc_cliente"];
$email_cliente 		= $_POST["txt_email_cliente"];
$sexo_cliente 		= $_POST["txt_sexo_cliente"];

$sql= "INSERT INTO cliente (nome_cliente, cel_cliente, nasc_cli, email_cli, sexo_cli) VALUES ('$nome_cliente', '$cel_cliente', '$nasc_cliente', '$email_cliente', '$sexo_cliente')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
	echo "<script type = 'text/javascript'> alert('Cadastro de $nome_cliente foi realizado com sucesso!'); location.href = 'index.php?link=5'</script>";




?>