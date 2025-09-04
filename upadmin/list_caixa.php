<div id="topolistitem">Contas Fechadas no Caixa</div>

<?php
$sql = "SELECT *, DATE_FORMAT(fechado, '%d/%m/%Y') AS fechado FROM pedidofechado ORDER BY id_fechado DESC";

$qry = mysql_query($sql);
while ($linha = mysql_fetch_array($qry)){	
?>
<div id="list_item">
<div id="txtlistitem"><strong>ID Pedido:</strong> <?php echo $linha[id_pedido]; ?></div>
<?php
$sqlcli = "SELECT * FROM cliente WHERE $linha[id_cli] = id_cliente";
$qrycli = mysql_query($sqlcli);
$linhacli = mysql_fetch_assoc($qrycli)
?>
<div id="txtlistitem"><strong>Cliente:</strong> <?php echo $linhacli[nome_cliente]; ?></div>
<div id="txtlistitem"><strong>Total:</strong>  R$<?php echo number_format($linha[totalconta],2,',','.'); ?></div>
<div id="txtlistitem"><strong>Fechada em:</strong> <?php echo $linha[fechado]; ?></div>
<div id="editlistitem">
    <a href="index.php?link=16&id=<?php echo $linha[id_fechado]; ?>">mais infoma&ccedil;&otilde;es ...</a>
</div>
</div>
<?php } ?>
