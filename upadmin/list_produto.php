<div id="topolistitem">Listagem de Produtos</div>

<?php
$sql = "SELECT * FROM produtos ORDER BY id_produto DESC";

$qry = mysql_query($sql);
while ($linha = mysql_fetch_array($qry)){	
?>
<div id="list_item">
<div id="titulolistitem"><?php echo $linha[nome_produto]?></div>
<div id="imglistitem"><img src =imagens/<?php echo $linha[img_produto];?> border =0 width=50px height=50px align=left></div>
<div id="txtlistitem"><strong>ID:</strong> <?php echo $linha[id_produto]; ?> | <strong>Valor:</strong> <?php echo $linha[valor_produto]; ?></div>
<div id="editlistitem">
	<strong>Editar Produto</strong>:
    <a href="index.php?link=2&amp;acao=Alterar&amp;id=<?php echo $linha[id_produto]; ?>"><img src="imagens/alterar.gif" width="16" height="16" border="0" /></a>
	<a href="index.php?link=2&amp;acao=Excluir&amp;id=<?php echo $linha[id_produto]; ?>"><img src="imagens/excluir.gif" width="16" height="16" border="0" /></a></div>
</div>
<?php } ?>
