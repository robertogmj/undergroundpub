<div id="topolistitem">Listagem de Funcionarios</div>

<?php
$sql = "SELECT * FROM funcionario ORDER BY id_funcionario DESC LIMIT 10";

$qry = mysql_query($sql);
while ($linha = mysql_fetch_array($qry)){	

$sql_funcao = "SELECT * FROM funcionario_cats where id_cat_funcionario = $linha[id_cat_funcionario]";
$qry_funcao 	= mysql_query($sql_funcao);
$linha_funcao	= mysql_fetch_array($qry_funcao);
	
$funcao_funcionario		 = $linha_funcao[funcao_funcionario];
?>

<div id="list_item">
<div id="txtlistitem"><strong>ID:</strong> <?php echo $linha[id_funcionario]; ?></div>
<div id="txtlistitem"><strong>Nome:</strong><?php echo $linha[nome_funcionario]?></div>
<div id="txtlistitem"><strong>Login:</strong><?php echo $linha[login]?></div>
<div id="txtlistitem"><strong>Fun&ccedil;&atilde;o:</strong> <?php echo $linha_funcao[funcao_funcionario] ?></div>
<div id="editlistitem">
	<strong>Editar Funcionario:</strong>
    <a href="index.php?link=6&amp;acao=Alterar&amp;id=<?php echo $linha[id_funcionario]; ?>"><img src="imagens/alterar.gif" width="16" height="16" border="0" /></a>
	<a href="index.php?link=6&amp;acao=Excluir&amp;id=<?php echo $linha[id_funcionario]; ?>"><img src="imagens/excluir.gif" width="16" height="16" border="0" /></a></div>
</div>
<?php } ?>
