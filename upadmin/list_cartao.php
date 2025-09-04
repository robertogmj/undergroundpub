<div id="topolistitem">Listagem de Cart&otilde;es</div>

<?php
$sql = "SELECT * FROM cartao ORDER BY id_cartao DESC LIMIT 10";

$qry = mysql_query($sql);
while ($linha = mysql_fetch_array($qry)){	
?>
<div id="list_item">
<div id="txtlistitem"><strong>ID:</strong> <?php echo $linha[id_cartao]; ?></div>
<div id="txtlistitem"><strong>Cart&atilde;o:</strong> <?php echo $linha[codigo_cartao]; ?></div>
<div id="editlistitem">
	<strong>Editar Cart&atilde;o</strong>:
    <a href="index.php?link=10&amp;acao=Alterar&amp;id=<?php echo $linha[id_cartao]; ?>"><img src="imagens/alterar.gif" width="16" height="16" border="0" /></a>
	<a href="index.php?link=10&amp;acao=Excluir&amp;id=<?php echo $linha[id_cartao]; ?>"><img src="imagens/excluir.gif" width="16" height="16" border="0" /></a></div>
</div>
<?php } ?>
