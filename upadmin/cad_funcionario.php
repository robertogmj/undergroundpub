<?php

session_start();

include "conexao.php";

$acao 	= $_GET["acao"];
$id		= $_GET["id"];

if ($acao != "")
{
	$sql 	= "SELECT * FROM funcionario WHERE id_funcionario = '$id'  ";
	
	$qry 	= mysql_query($sql);
	$linha	= mysql_fetch_array($qry);
	
	$nome_funcionario		 = $linha[nome_funcionario];
	$login_funcionario		 = $linha[login];
	$senha_funcionario		 = $linha[senha];
	$cat_funcionario		 = $linha[id_cat_funcionario];
} 

?>
<div id="formcadastro">
	<div id="topoformcadastro">Cadastro de Funcionarios</div>
	<form action="op_funcionario.php" method="post" enctype="multipart/form-data" name="form1" id="form1">
		<div id="input_cadastro">
        	Nome: <input name="txt_nome_funcionario" type="text" id="txt_nome_funcionario" value="<?php echo $nome_funcionario; ?>" size="50" />
        </div>
        <div id="input_cadastro">
        	Login: <input name="txt_login_funcionario" type="text" id="txt_login_funcionario" value="<?php echo $login_funcionario; ?>" size="50" />
        </div>
        <div id="input_cadastro">
        	Senha: <input name="txt_senha_funcionario" type="text" id="txt_senha_funcionario" value="<?php echo $senha_funcionario; ?>" size="50" />
        </div>
		<div id="input_cadastro">
        	Fun&ccedil;&atilde;o: <select name= "txt_cat_funcionario" id="txt_cat_funcionario" onchange="MM_jumpMenu('parent',this,0)">
                  <option></option>
                  <?php
				$sqlcat = "SELECT * FROM funcionario_cats ORDER BY funcao_funcionario";				
				$qrycat = mysql_query($sqlcat);
				while ($linhacat = mysql_fetch_array($qrycat))
				{?>
                  <option value ="<?php echo $linhacat[id_cat_funcionario]; ?>"<?php if ($linhacat[id_cat_funcionario] == $cat_funcionario) echo "selected"; ?>><?php echo $linhacat[funcao_funcionario]; ?> </option>
                  <?php } ?>
              </select>
        </div>
		<div id="submit_cadastro">
        	<input type="submit" name="Submit" value="<?php if ($acao !="") {echo $acao;} else { echo "Cadastrar";} ?>" />
        </div> 
		<input name="acao" type="hidden" id="acao" value="<?php if ($acao !="") {echo $acao;} else { echo "Cadastrar";} ?>" />
		<input name="id" type="hidden" id="id" value="<?php echo $id; ?>" />
	</form>
</div>