<?php

session_start();

include "conexao.php";

$acao 	= $_GET["acao"];
$id		= $_GET["id"];

if ($acao != "")
{
	$sql 	= "SELECT * FROM cliente WHERE id_cliente = '$id'  ";
	
	$qry 	= mysql_query($sql);
	$linha	= mysql_fetch_array($qry);
	
	$nome_cliente		 = $linha[nome_cliente];
	$cel_cliente		 = $linha[cel_cliente];
} 

?>
<div id="formcadastro">
	<div id="topoformcadastro">Cadastro de Clientes</div>
	<form action="op_cliente.php" method="post" enctype="multipart/form-data" name="form1" id="form1">
		<div id="input_cadastro">
        	Nome: <input name="txt_nome_cliente" type="text" id="txt_nome_cliente" value="<?php echo $nome_cliente; ?>" size="50" />
        </div>
		<div id="input_cadastro">
        	Celular: <input name="txt_cel_cliente" type="text" id="txt_cel_cliente" value="<?php echo $cel_cliente; ?>" size="50" />
        </div>
		<div id="submit_cadastro">
        	<input type="submit" name="Submit" value="<?php if ($acao !="") {echo $acao;} else { echo "Cadastrar";} ?>" />
        </div> 
		<input name="acao" type="hidden" id="acao" value="<?php if ($acao !="") {echo $acao;} else { echo "Cadastrar";} ?>" />
		<input name="id" type="hidden" id="id" value="<?php echo $id; ?>" />
	</form>
</div>