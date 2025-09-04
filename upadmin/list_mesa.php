<div id="topolistitem">Listagem de Mesas</div>

<?php
$sql = "SELECT * FROM mesa ORDER BY num_mesa DESC LIMIT 10";

$qry = mysql_query($sql);
while ($linha = mysql_fetch_array($qry)){	
?>
<div id="list_item">
<div id="txtlistitem"><strong>ID:</strong> <?php echo $linha[id_mesa]; ?></div>
<div id="txtlistitem"><strong>Mesa:</strong> <?php echo $linha[num_mesa]; ?></div>
<div id="editlistitem">
	<strong>Editar Mesa</strong>:
    <a href="index.php?link=13&amp;acao=Alterar&amp;id=<?php echo $linha[id_mesa]; ?>"><img src="imagens/alterar.gif" width="16" height="16" border="0" /></a>
	<a href="index.php?link=13&amp;acao=Excluir&amp;id=<?php echo $linha[id_mesa]; ?>"><img src="imagens/excluir.gif" width="16" height="16" border="0" /></a></div>
</div>
<?php } ?>
