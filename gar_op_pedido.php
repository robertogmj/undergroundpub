<?php
include "conexao.php";
$id					 	= $_POST["id"];
$idpropedidobeb			= $_POST["idpropedidobeb"];
$idpropedidobeb2		= $_POST["idpropedidobeb2"];
$idpropedidobeb3		= $_POST["idpropedidobeb3"];
$idpropedidobeb4		= $_POST["idpropedidobeb4"];
$idpropedidobeb5		= $_POST["idpropedidobeb5"];
$idpropedidobeb6		= $_POST["idpropedidobeb6"];
$idpropedidobeb7		= $_POST["idpropedidobeb7"];
$idpropedidobeb8		= $_POST["idpropedidobeb8"];
$idpropedidobeb9		= $_POST["idpropedidobeb9"];
$idpropedidobeb10		= $_POST["idpropedidobeb10"];
$idpropedidoisca		= $_POST["idpropedidoisca"];
$idpropedidoisca2		= $_POST["idpropedidoisca2"];
$idpropedidoisca3		= $_POST["idpropedidoisca3"];
$idpropedidoprato		= $_POST["idpropedidoprato"];

if($idpropedidobeb != ""){
	$sqlbeb = "SELECT * FROM produtos WHERE $idpropedidobeb = id_produto";
	$qrybeb = mysql_query($sqlbeb);
	$linhabeb = mysql_fetch_assoc($qrybeb);
	$sql= "INSERT INTO consumo (id_pedido, id_produto, valor_produto, id_status) VALUES ('$id', '$idpropedidobeb', '$linhabeb[valor_produto]',   '1')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
}

if($idpropedidobeb2 != ""){
	$sqlbeb2 = "SELECT * FROM produtos WHERE $idpropedidobeb2 = id_produto";
	$qrybeb2 = mysql_query($sqlbeb2);
	$linhabeb2 = mysql_fetch_assoc($qrybeb2);
	$sql= "INSERT INTO consumo (id_pedido, id_produto, valor_produto, id_status) VALUES ('$id', '$idpropedidobeb2', '$linhabeb2[valor_produto]',   '1')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
}

if($idpropedidobeb3 != ""){
	$sqlbeb3 = "SELECT * FROM produtos WHERE $idpropedidobeb3 = id_produto";
	$qrybeb3 = mysql_query($sqlbeb3);
	$linhabeb3 = mysql_fetch_assoc($qrybeb3);
	$sql= "INSERT INTO consumo (id_pedido, id_produto, valor_produto, id_status) VALUES ('$id', '$idpropedidobeb3', '$linhabeb3[valor_produto]',   '1')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
}

if($idpropedidobeb4 != ""){
	$sqlbeb4 = "SELECT * FROM produtos WHERE $idpropedidobeb4 = id_produto";
	$qrybeb4 = mysql_query($sqlbeb4);
	$linhabeb4 = mysql_fetch_assoc($qrybeb4);
	$sql= "INSERT INTO consumo (id_pedido, id_produto, valor_produto, id_status) VALUES ('$id', '$idpropedidobeb4', '$linhabeb4[valor_produto]',   '1')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
}

if($idpropedidobeb5 != ""){
	$sqlbeb5 = "SELECT * FROM produtos WHERE $idpropedidobeb5 = id_produto";
	$qrybeb5 = mysql_query($sqlbeb5);
	$linhabeb5 = mysql_fetch_assoc($qrybeb5);
	$sql= "INSERT INTO consumo (id_pedido, id_produto, valor_produto, id_status) VALUES ('$id', '$idpropedidobeb5', '$linhabeb5[valor_produto]',   '1')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
}

if($idpropedidobeb6 != ""){
	$sqlbeb6 = "SELECT * FROM produtos WHERE $idpropedidobeb6 = id_produto";
	$qrybeb6 = mysql_query($sqlbeb6);
	$linhabeb6 = mysql_fetch_assoc($qrybeb6);
	$sql= "INSERT INTO consumo (id_pedido, id_produto, valor_produto, id_status) VALUES ('$id', '$idpropedidobeb6', '$linhabeb6[valor_produto]',   '1')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
}

if($idpropedidobeb7 != ""){
	$sqlbeb7 = "SELECT * FROM produtos WHERE $idpropedidobeb7 = id_produto";
	$qrybeb7 = mysql_query($sqlbeb7);
	$linhabeb7 = mysql_fetch_assoc($qrybeb7);
	$sql= "INSERT INTO consumo (id_pedido, id_produto, valor_produto, id_status) VALUES ('$id', '$idpropedidobeb7', '$linhabeb7[valor_produto]',   '1')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
}

if($idpropedidobeb8 != ""){
	$sqlbeb8 = "SELECT * FROM produtos WHERE $idpropedidobeb8 = id_produto";
	$qrybeb8 = mysql_query($sqlbeb8);
	$linhabeb8 = mysql_fetch_assoc($qrybeb8);
	$sql= "INSERT INTO consumo (id_pedido, id_produto, valor_produto, id_status) VALUES ('$id', '$idpropedidobeb8', '$linhabeb8[valor_produto]',   '1')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
}

if($idpropedidobeb9 != ""){
	$sqlbeb9 = "SELECT * FROM produtos WHERE $idpropedidobeb9 = id_produto";
	$qrybeb9 = mysql_query($sqlbeb9);
	$linhabeb9 = mysql_fetch_assoc($qrybeb9);
	$sql= "INSERT INTO consumo (id_pedido, id_produto, valor_produto, id_status) VALUES ('$id', '$idpropedidobeb9', '$linhabeb9[valor_produto]',   '1')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
}

if($idpropedidobeb10 != ""){
	$sqlbeb10 = "SELECT * FROM produtos WHERE $idpropedidobeb10 = id_produto";
	$qrybeb10 = mysql_query($sqlbeb10);
	$linhabeb10 = mysql_fetch_assoc($qrybeb10);
	$sql= "INSERT INTO consumo (id_pedido, id_produto, valor_produto, id_status) VALUES ('$id', '$idpropedidobeb10', '$linhabeb10[valor_produto]',   '1')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
}

if($idpropedidoisca != ""){
	$sqlisca = "SELECT * FROM produtos WHERE $idpropedidoisca = id_produto";
	$qryisca = mysql_query($sqlisca);
	$linhaisca = mysql_fetch_assoc($qryisca);
	$sql= "INSERT INTO consumo (id_pedido, id_produto, valor_produto, id_status) VALUES ('$id', '$idpropedidoisca', '$linhaisca[valor_produto]',   '1')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
}

if($idpropedidoisca2 != ""){
	$sqlisca2 = "SELECT * FROM produtos WHERE $idpropedidoisca2 = id_produto";
	$qryisca2 = mysql_query($sqlisca2);
	$linhaisca2 = mysql_fetch_assoc($qryisca2);
	$sql= "INSERT INTO consumo (id_pedido, id_produto, valor_produto, id_status) VALUES ('$id', '$idpropedidoisca2', '$linhaisca2[valor_produto]',   '1')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
}

if($idpropedidoisca3 != ""){
	$sqlisca3 = "SELECT * FROM produtos WHERE $idpropedidoisca3 = id_produto";
	$qryisca3 = mysql_query($sqlisca3);
	$linhaisca3 = mysql_fetch_assoc($qryisca3);
	$sql= "INSERT INTO consumo (id_pedido, id_produto, valor_produto, id_status) VALUES ('$id', '$idpropedidoisca3', '$linhaisca3[valor_produto]',   '1')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
}


if($idpropedidoprato != ""){
	$sqlprato = "SELECT * FROM produtos WHERE $idpropedidoprato = id_produto";
	$qryprato = mysql_query($sqlprato);
	$linhaprato = mysql_fetch_assoc($qryprato);
	$sql= "INSERT INTO consumo (id_pedido, id_produto, valor_produto, id_status) VALUES ('$id', '$idpropedidoprato', '$linhaprato[valor_produto]',   '1')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
}

echo "<script type = 'text/javascript'> location.href = 'index.php?link=2'</script>";

?>
