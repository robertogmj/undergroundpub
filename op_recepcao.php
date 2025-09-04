<?php
include "conexao.php";
$idclientelivre		= $_POST["idclientelivre"];
$cod_cartao 		= $_POST["cod_cartao"];

	$sqlcode = "SELECT * FROM cartao WHERE codigo_cartao = $cod_cartao ";
	$qrycode = mysql_query($sqlcode);
	$linhacode = mysql_fetch_assoc($qrycode);
	$idcartao = $linhacode[id_cartao];
	
	if(($idcartao == "") OR ($idclientelivre == "") OR ($cod_cartao == "")){	
		echo "
			<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php'>
			<script type \"text/JavaScript\">
				alert(\"Porfavor verifique se o Codigo do Cartao esta correto ou se o cliente foi selecionado.\");
			</script>";
		print "<script type = 'text/javascript'> location.href = 'index.php?link=5'</script>";		
	}else{	
		$sql= "INSERT INTO pedido (id_card, id_cli) VALUES ('$idcartao', '$idclientelivre')";
		mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
		echo "<script type = 'text/javascript'> location.href = 'index.php?link=5'</script>";
		}
?>
