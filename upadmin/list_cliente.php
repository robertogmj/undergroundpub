<div id="topolistitem">Listagem de Clientes</div>

<?php
$sql = "SELECT * FROM cliente ORDER BY id_cliente DESC LIMIT 10";

$qry = mysql_query($sql);
while ($linha = mysql_fetch_array($qry)){	
?>
<div id="list_item">
<div id="txtlistitem"><strong>ID:</strong> <?php echo $linha[id_cliente]; ?></div>
<div id="txtlistitem"><strong>Nome:</strong><?php echo $linha[nome_cliente]?></div>
<div id="txtlistitem"><strong>Celular:</strong> <?php echo $linha[cel_cliente]; ?></div>
<div id="editlistitem">
	<strong>Editar:</strong>
    <a href="index.php?link=4&amp;acao=Alterar&amp;id=<?php echo $linha[id_cliente]; ?>"><img src="imagens/alterar.gif" width="16" height="16" border="0" /></a>
	<a href="index.php?link=4&amp;acao=Excluir&amp;id=<?php echo $linha[id_cliente]; ?>"><img src="imagens/excluir.gif" width="16" height="16" border="0" /></a></div>
</div>
<?php } ?>
