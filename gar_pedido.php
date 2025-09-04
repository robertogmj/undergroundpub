<?php
include "conexao.php";
$id					 = $_GET["id"];
$idmesalivre 		= $_POST["idmesalivre"];
$idclientelivre		= $_POST["idclientelivre"];
$id_funcionario		= $_SESSION["idfuncionario"];
?>
<?php
if($id == ""){

	$sql = "UPDATE pedido SET
	id_mesa		 		= '$idmesalivre' 	,
	id_func 			= '$id_funcionario'
	WHERE id_cli 		= '$idclientelivre' ";
	mysql_query($sql) or die ("Erro:005 - Os dados Pedidosss não foram alterados");
	
	$sql = "UPDATE mesa SET
	status	 				= 1 
	WHERE id_mesa	 		= '$idmesalivre' ";
	mysql_query($sql) or die ("Erro:005 - Os dados Mesa não foram alterados");
	
	$sqlliv = "SELECT * FROM pedido WHERE $idclientelivre = id_cli";
	$qryliv = mysql_query($sqlliv);
	while ($linhaliv = mysql_fetch_array($qryliv)){
	$id = $linhaliv[id_pedido];
	}
}else{
	$sqlliv = "SELECT * FROM pedido WHERE $id = id_pedido";
	$qryliv = mysql_query($sqlliv);
	while ($linhaliv = mysql_fetch_array($qryliv)){
	$idmesalivre = $linhaliv[id_mesa];
	$idclientelivre = $linhaliv[id_cli];
	}
}

if(($idmesalivre == "") OR ($idclientelivre == "") OR ($id == "")){	
		echo "
			<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php'>
			<script type \"text/JavaScript\">
				alert(\"Porfavor verifique se o Cliente e/ou Mesa foram selecionados.\");
			</script>";
		print "<script type = 'text/javascript'> location.href = 'index.php?link=2'</script>";		
	}else{

?>
<?php
	$sqlcard = "SELECT * FROM pedido WHERE $id = id_pedido";
	$qrycard = mysql_query($sqlcard);
	$linhacard = mysql_fetch_assoc($qrycard);
	
	$sqlcode = "SELECT * FROM cartao WHERE id_cartao = $linhacard[id_card] ";
	$qrycode = mysql_query($sqlcode);
	$linhacode = mysql_fetch_assoc($qrycode);

	$sqlmesa = "SELECT * FROM mesa WHERE $idmesalivre = id_mesa";
	$qrymesa = mysql_query($sqlmesa);
	$linhamesa = mysql_fetch_assoc($qrymesa);
	
	$sqlcli = "SELECT * FROM cliente WHERE $idclientelivre = id_cliente";
	$qrycli = mysql_query($sqlcli);
	$linhacli = mysql_fetch_assoc($qrycli);
?>	
<div id="boxtopogar">
<div id="imgpedgar"><img src="upadmin/imagens/icogarcom.jpg" width="50" height="50" /></div>
<div class="nomegar"><strong>Atendente:</strong> <?php echo $_SESSION["nomefuncionario"]; ?></div>
<div class="nomegar"><strong>Cartao:</strong> <?php echo "$linhacode[codigo_cartao]"; ?></div>
<div class="nomegar"><strong>Mesa:</strong> <?php echo "$linhamesa[num_mesa]"; ?></div><br />
<div class="nomegar"><strong>Cliente:</strong> <?php echo "$linhacli[nome_cliente]"; ?></div>
<div class="nomegar"><a href="index.php?link=2"><strong>Voltar</strong></a></div>
</div>
<form action="index.php?link=7" method="post" enctype="multipart/form-data" name="form1" id="form1">
<div id="garcol1">
	<div class="titgar">Shorts Drinks</div>
    <?php
	$sql = "SELECT * FROM produtos WHERE id_catproduto = 2 ORDER BY nome_produto";
	$qry = mysql_query($sql);
	while ($linha = mysql_fetch_array($qry)){	
	?>
    <div id="boxlistcardapio">
	<div id="imgpedgar"><img src =upadmin/imagens/<?php echo $linha[img_produto];?> border =0 width=50px height=50px align=left></div>
	<div id="titgar"><?php echo $linha[nome_produto]?></div>
	<strong>Valor:</strong> <?php echo $linha[valor_produto]; ?>
    <input name="idpropedidobeb" id="idpropedidobeb" type="radio" value="<?php echo $linha[id_produto]; ?>" />
    </div>	
    <?php } ?>
    <div class="titgar">Long Drinks</div>
    <?php
	$sql = "SELECT * FROM produtos WHERE id_catproduto = 6 ORDER BY nome_produto";
	$qry = mysql_query($sql);
	while ($linha = mysql_fetch_array($qry)){	
	?>
    <div id="boxlistcardapio">
	<div id="imgpedgar"><img src =upadmin/imagens/<?php echo $linha[img_produto];?> border =0 width=50px height=50px align=left></div>
	<div id="titgar"><?php echo $linha[nome_produto]?></div>
	<strong>Valor:</strong> <?php echo $linha[valor_produto]; ?>
    <input name="idpropedidobeb2" id="idpropedidobeb2" type="radio" value="<?php echo $linha[id_produto]; ?>" />
    </div>	
    <?php } ?>
     <div class="titgar">Hot Drinks</div>
    <?php
	$sql = "SELECT * FROM produtos WHERE id_catproduto = 7 ORDER BY nome_produto";
	$qry = mysql_query($sql);
	while ($linha = mysql_fetch_array($qry)){	
	?>
    <div id="boxlistcardapio">
	<div id="imgpedgar"><img src =upadmin/imagens/<?php echo $linha[img_produto];?> border =0 width=50px height=50px align=left></div>
	<div id="titgar"><?php echo $linha[nome_produto]?></div>
	<strong>Valor:</strong> <?php echo $linha[valor_produto]; ?>
    <input name="idpropedidobeb3" id="idpropedidobeb3" type="radio" value="<?php echo $linha[id_produto]; ?>" />
    </div>	
    <?php } ?>
     <div class="titgar">Vodka</div>
    <?php
	$sql = "SELECT * FROM produtos WHERE id_catproduto = 8 ORDER BY nome_produto";
	$qry = mysql_query($sql);
	while ($linha = mysql_fetch_array($qry)){	
	?>
    <div id="boxlistcardapio">
	<div id="imgpedgar"><img src =upadmin/imagens/<?php echo $linha[img_produto];?> border =0 width=50px height=50px align=left></div>
	<div id="titgar"><?php echo $linha[nome_produto]?></div>
	<strong>Valor:</strong> <?php echo $linha[valor_produto]; ?>
    <input name="idpropedidobeb4" id="idpropedidobeb4" type="radio" value="<?php echo $linha[id_produto]; ?>" />
    </div>	
    <?php } ?>
     <div class="titgar">Whisky</div>
    <?php
	$sql = "SELECT * FROM produtos WHERE id_catproduto = 9 ORDER BY nome_produto";
	$qry = mysql_query($sql);
	while ($linha = mysql_fetch_array($qry)){	
	?>
    <div id="boxlistcardapio">
	<div id="imgpedgar"><img src =upadmin/imagens/<?php echo $linha[img_produto];?> border =0 width=50px height=50px align=left></div>
	<div id="titgar"><?php echo $linha[nome_produto]?></div>
	<strong>Valor:</strong> <?php echo $linha[valor_produto]; ?>
    <input name="idpropedidobeb5" id="idpropedidobeb5" type="radio" value="<?php echo $linha[id_produto]; ?>" />
    </div>	
    <?php } ?>
     <div class="titgar">Tequila</div>
    <?php
	$sql = "SELECT * FROM produtos WHERE id_catproduto = 10 ORDER BY nome_produto";
	$qry = mysql_query($sql);
	while ($linha = mysql_fetch_array($qry)){	
	?>
    <div id="boxlistcardapio">
	<div id="imgpedgar"><img src =upadmin/imagens/<?php echo $linha[img_produto];?> border =0 width=50px height=50px align=left></div>
	<div id="titgar"><?php echo $linha[nome_produto]?></div>
	<strong>Valor:</strong> <?php echo $linha[valor_produto]; ?>
    <input name="idpropedidobeb6" id="idpropedidobeb6" type="radio" value="<?php echo $linha[id_produto]; ?>" />
    </div>	
    <?php } ?>
     <div class="titgar">Wines</div>
    <?php
	$sql = "SELECT * FROM produtos WHERE id_catproduto = 11 ORDER BY nome_produto";
	$qry = mysql_query($sql);
	while ($linha = mysql_fetch_array($qry)){	
	?>
    <div id="boxlistcardapio">
	<div id="imgpedgar"><img src =upadmin/imagens/<?php echo $linha[img_produto];?> border =0 width=50px height=50px align=left></div>
	<div id="titgar"><?php echo $linha[nome_produto]?></div>
	<strong>Valor:</strong> <?php echo $linha[valor_produto]; ?>
    <input name="idpropedidobeb7" id="idpropedidobeb7" type="radio" value="<?php echo $linha[id_produto]; ?>" />
    </div>	
    <?php } ?>
     <div class="titgar">Sparkling</div>
    <?php
	$sql = "SELECT * FROM produtos WHERE id_catproduto = 12 ORDER BY nome_produto";
	$qry = mysql_query($sql);
	while ($linha = mysql_fetch_array($qry)){	
	?>
    <div id="boxlistcardapio">
	<div id="imgpedgar"><img src =upadmin/imagens/<?php echo $linha[img_produto];?> border =0 width=50px height=50px align=left></div>
	<div id="titgar"><?php echo $linha[nome_produto]?></div>
	<strong>Valor:</strong> <?php echo $linha[valor_produto]; ?>
    <input name="idpropedidobeb8" id="idpropedidobeb8" type="radio" value="<?php echo $linha[id_produto]; ?>" />
    </div>	
    <?php } ?>
     <div class="titgar">Beers</div>
    <?php
	$sql = "SELECT * FROM produtos WHERE id_catproduto = 13 ORDER BY nome_produto";
	$qry = mysql_query($sql);
	while ($linha = mysql_fetch_array($qry)){	
	?>
    <div id="boxlistcardapio">
	<div id="imgpedgar"><img src =upadmin/imagens/<?php echo $linha[img_produto];?> border =0 width=50px height=50px align=left></div>
	<div id="titgar"><?php echo $linha[nome_produto]?></div>
	<strong>Valor:</strong> <?php echo $linha[valor_produto]; ?>
    <input name="idpropedidobeb9" id="idpropedidobeb9" type="radio" value="<?php echo $linha[id_produto]; ?>" />
    </div>	
    <?php } ?>
     <div class="titgar">Soft Dinks</div>
    <?php
	$sql = "SELECT * FROM produtos WHERE id_catproduto = 14 ORDER BY nome_produto";
	$qry = mysql_query($sql);
	while ($linha = mysql_fetch_array($qry)){	
	?>
    <div id="boxlistcardapio">
	<div id="imgpedgar"><img src =upadmin/imagens/<?php echo $linha[img_produto];?> border =0 width=50px height=50px align=left></div>
	<div id="titgar"><?php echo $linha[nome_produto]?></div>
	<strong>Valor:</strong> <?php echo $linha[valor_produto]; ?>
    <input name="idpropedidobeb10" id="idpropedidobeb10" type="radio" value="<?php echo $linha[id_produto]; ?>" />
    </div>	
    <?php } ?>
</div>
<div id="garcol2">
	<div class="titgar">Sandwiches</div>
    <?php
	$sql = "SELECT * FROM produtos WHERE id_catproduto = 3 ORDER BY nome_produto";
	$qry = mysql_query($sql);
	while ($linha = mysql_fetch_array($qry)){	
	?>
    <div id="boxlistcardapio">
	<div id="imgpedgar"><img src =upadmin/imagens/<?php echo $linha[img_produto];?> border =0 width=50px height=50px align=left></div>
	<div id="titgar"><?php echo $linha[nome_produto]?></div>	
	<strong>Valor:</strong> <?php echo $linha[valor_produto]; ?>
    <input name="idpropedidoisca" id="idpropedidoisca" type="radio" value="<?php echo $linha[id_produto]; ?>" />	
    </div>
    <?php } ?>
    <div class="titgar">Soups and Creams</div>
    <?php
	$sql = "SELECT * FROM produtos WHERE id_catproduto = 4 ORDER BY nome_produto";
	$qry = mysql_query($sql);
	while ($linha = mysql_fetch_array($qry)){	
	?>
    <div id="boxlistcardapio">
	<div id="imgpedgar"><img src =upadmin/imagens/<?php echo $linha[img_produto];?> border =0 width=50px height=50px align=left></div>
	<div id="titgar"><?php echo $linha[nome_produto]?></div>	
	<strong>Valor:</strong> <?php echo $linha[valor_produto]; ?>
    <input name="idpropedidoisca2" id="idpropedidoisca2" type="radio" value="<?php echo $linha[id_produto]; ?>" />	
    </div>
    <?php } ?>
    <div class="titgar">Desserts</div>
    <?php
	$sql = "SELECT * FROM produtos WHERE id_catproduto = 5 ORDER BY nome_produto";
	$qry = mysql_query($sql);
	while ($linha = mysql_fetch_array($qry)){	
	?>
    <div id="boxlistcardapio">
	<div id="imgpedgar"><img src =upadmin/imagens/<?php echo $linha[img_produto];?> border =0 width=50px height=50px align=left></div>
	<div id="titgar"><?php echo $linha[nome_produto]?></div>	
	<strong>Valor:</strong> <?php echo $linha[valor_produto]; ?>
    <input name="idpropedidoisca3" id="idpropedidoisca3" type="radio" value="<?php echo $linha[id_produto]; ?>" />	
    </div>
    <?php } ?>
</div>
<div id="garcol3">
	<div class="titgar">Appetizers</div>
    <?php
	$sql = "SELECT * FROM produtos WHERE id_catproduto = 1 ORDER BY nome_produto";
	$qry = mysql_query($sql);
	while ($linha = mysql_fetch_array($qry)){	
	?>
    <div id="boxlistcardapio">
	<div id="imgpedgar"><img src =upadmin/imagens/<?php echo $linha[img_produto];?> border =0 width=50px height=50px align=left></div>
	<div id="titgar"><?php echo $linha[nome_produto]?></div>	
	<strong>Valor:</strong> <?php echo $linha[valor_produto]; ?>
    <input name="idpropedidoprato" id="idpropedidoprato" type="radio" value="<?php echo $linha[id_produto]; ?>" />	
    </div>
    <?php } ?>
</div>
<div id="botaook">
<input name="id" type="hidden" id="id" value="<?php echo $id; ?>" />
<input type="submit" name="Submit" value="Realizar Pedido" />
</div>
<?php } ?>