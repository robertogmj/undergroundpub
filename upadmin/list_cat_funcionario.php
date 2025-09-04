<div id="topolistitem">Listagem de Fun&ccedil;&otilde;es de Funcionarios</div>

<?php
$sql = "SELECT * FROM funcionario_cats ORDER BY id_cat_funcionario DESC LIMIT 10";

$qry = mysql_query($sql);
while ($linha = mysql_fetch_array($qry)){	
?>
<div id="list_item">
<div id="txtlistitem"><strong>ID:</strong> <?php echo $linha[id_cat_funcionario]; ?></div>
<div id="txtlistitem"><strong>Fun&ccedil;&atilde;o:</strong> <?php echo $linha[funcao_funcionario]; ?></div>
<div id="editlistitem">
	<strong>Editar Categoria:</strong>
    <a href="index.php?link=8&amp;acao=Alterar&amp;id=<?php echo $linha[id_cat_funcionario]; ?>"><img src="imagens/alterar.gif" width="16" height="16" border="0" /></a>
	<a href="index.php?link=8&amp;acao=Excluir&amp;id=<?php echo $linha[id_cat_funcionario]; ?>"><img src="imagens/excluir.gif" width="16" height="16" border="0" /></a></div>
</div>
<?php } ?>
