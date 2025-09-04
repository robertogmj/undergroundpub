<?php

session_start();

include "conexao.php";

$acao 	= $_GET["acao"];
$id		= $_GET["id"];

if ($acao != "")
{
	$sql 	= "SELECT * FROM produtos WHERE id_produto = '$id'  ";
	
	$qry 	= mysql_query($sql);
	$linha	= mysql_fetch_array($qry);
	
	$nome_produto		 = $linha[nome_produto];
	$valor_produto		 = $linha[valor_produto];
	$img_produto		 = $linha[img_produto];
	$descricao_produto	 = $linha[descricao_produto];
	$cat_produto		 = $linha[id_cat_produto];
} 

?>
<div id="formcadastro">
	<div id="topoformcadastro">Cadastro de Produtos</div>
	<form action="op_produto.php" method="post" enctype="multipart/form-data" name="form1" id="form1">
		<div id="input_cadastro">
        	Nome Produto: <input name="txt_nome_produto" type="text" id="txt_nome_produto" value="<?php echo $nome_produto; ?>" size="50" />
        </div>
        <div id="input_cadastro">
        	Tipo: <select name= "txt_cat_produto" id="txt_cat_produto" onchange="MM_jumpMenu('parent',this,0)">
                  <option></option>
                  <?php
				$sqlcat = "SELECT * FROM produto_cats ORDER BY tipo_produto";				
				$qrycat = mysql_query($sqlcat);
				while ($linhacat = mysql_fetch_array($qrycat))
				{?>
                  <option value ="<?php echo $linhacat[id_cat_produto]; ?>"<?php if ($linhacat[id_cat_produto] == $cat_produto) echo "selected"; ?>><?php echo $linhacat[tipo_produto]; ?> </option>
                  <?php } ?>
              </select>
        </div>
        <div id="input_cadastro">
        	Valor Produto: <input name="txt_valor_produto" type="text" id="txt_valor_produto" value="<?php echo $valor_produto; ?>" size="20" />
        </div>
		<div id="img_cadastro">
        	Imagem: <input name="nome_arquivo" type="file" id="nome_arquivo" size="26"  />
        </div>
		<?php if($foto != ""){ ?>
			<a href="imagens/<?php echo $foto;?>" rel="lightbox[roadtrip]" ><?php echo "<img src =imagens/".$foto." border =0 width=50px height=50px align=left>"; ?> </a>
		<?php } ?>			
		<div id="descricao_cadastro">
        	<div id="descricao_cadastro">Descri&ccedil;&atilde;o do Produto: </div>
            <textarea name="txt_descricao_produto" cols="50" rows="3" id="txt_descricao_produto"><?php echo $descricao_produto; ?></textarea>
        </div>
		<div id="submit_cadastro">
        	<input type="submit" name="Submit" value="<?php if ($acao !="") {echo $acao;} else { echo "Cadastrar";} ?>" />
        </div> 
		<input name="acao" type="hidden" id="acao" value="<?php if ($acao !="") {echo $acao;} else { echo "Cadastrar";} ?>" />
		<input name="id" type="hidden" id="id" value="<?php echo $id; ?>" />
		<input name="txt_foto" type="hidden" id="txt_foto" value="<?php echo $foto; ?>" />
	</form>
</div>