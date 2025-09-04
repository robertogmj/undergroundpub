<?php

session_start();

include "conexao.php";

$acao 	= $_GET["acao"];
$id		= $_GET["id"];

if ($acao != "")
{
	$sql 	= "SELECT * FROM mesa WHERE id_mesa = '$id'  ";
	
	$qry 	= mysql_query($sql);
	$linha	= mysql_fetch_array($qry);
	
	$num_mesa		 = $linha[num_mesa];
} 

?>
<div id="formcadastro">
	<div id="topoformcadastro">Cadastro de Mesas</div>
	<form action="op_mesa.php" method="post" enctype="multipart/form-data" name="form1" id="form1">
		<div id="input_cadastro">
        	N&uacute;mero da Mesa: <input name="txt_num_mesa" type="text" id="txt_num_mesa" value="<?php echo $num_mesa; ?>" size="40" />
        </div>		
		<div id="submit_cadastro">
        	<input type="submit" name="Submit" value="<?php if ($acao !="") {echo $acao;} else { echo "Cadastrar";} ?>" />
        </div> 
		<input name="acao" type="hidden" id="acao" value="<?php if ($acao !="") {echo $acao;} else { echo "Cadastrar";} ?>" />
		<input name="id" type="hidden" id="id" value="<?php echo $id; ?>" />
	</form>
</div>