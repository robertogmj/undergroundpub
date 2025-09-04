<?php

session_start();

include "conexao.php";

$acao 	= $_GET["acao"];
$id		= $_GET["id"];

if ($acao != "")
{
	$sql 	= "SELECT * FROM funcionario_cats WHERE id_cat_funcionario = '$id'  ";
	
	$qry 	= mysql_query($sql);
	$linha	= mysql_fetch_array($qry);
	
	$funcao_funcionario		 = $linha[funcao_funcionario];
} 

?>
<div id="formcadastro">
	<div id="topoformcadastro">Cadastro de Fun&ccedil;&otilde;es de Funcionarios</div>
	<form action="op_cat_funcionario.php" method="post" enctype="multipart/form-data" name="form1" id="form1">
		<div id="input_cadastro">
        	Fun&ccedil;ao: <input name="txt_funcao_funcionario" type="text" id="txt_funcao_funcionario" value="<?php echo $funcao_funcionario; ?>" size="50" />
        </div>		
		<div id="submit_cadastro">
        	<input type="submit" name="Submit" value="<?php if ($acao !="") {echo $acao;} else { echo "Cadastrar";} ?>" />
        </div> 
		<input name="acao" type="hidden" id="acao" value="<?php if ($acao !="") {echo $acao;} else { echo "Cadastrar";} ?>" />
		<input name="id" type="hidden" id="id" value="<?php echo $id; ?>" />
	</form>
</div>