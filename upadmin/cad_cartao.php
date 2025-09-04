<?php

session_start();

include "conexao.php";

$acao 	= $_GET["acao"];
$id		= $_GET["id"];

if ($acao != "")
{
	$sql 	= "SELECT * FROM cartao WHERE id_cartao = '$id'  ";
	
	$qry 	= mysql_query($sql);
	$linha	= mysql_fetch_array($qry);
	
	$codigo_cartao		 = $linha[codigo_cartao];
} 

?>
<div id="formcadastro">
	<div id="topoformcadastro">Cadastro de Cart&atilde;o</div>
	<form action="op_cartao.php" method="post" enctype="multipart/form-data" name="form1" id="form1">
		<div id="input_cadastro">
        	C&oacute;digo do Cart&atilde;o: <input name="txt_codigo_cartao" type="text" id="txt_codigo_cartao" value="<?php echo $codigo_cartao; ?>" size="40" />
        </div>		
		<div id="submit_cadastro">
        	<input type="submit" name="Submit" value="<?php if ($acao !="") {echo $acao;} else { echo "Cadastrar";} ?>" />
        </div> 
		<input name="acao" type="hidden" id="acao" value="<?php if ($acao !="") {echo $acao;} else { echo "Cadastrar";} ?>" />
		<input name="id" type="hidden" id="id" value="<?php echo $id; ?>" />
	</form>
</div>