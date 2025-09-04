<?php
include "conexao.php";
$txt_card			 	= $_POST["txt_card"];
$txt_mesa			 	= $_POST["txt_mesa"];
?>
<div id="boxnomeatendente">
<div id="imggarcom"><img src="upadmin/imagens/icogarcom.jpg" width="80" height="80" /></div>
<div class="titulos">Gar&ccedil;om: </div>
<div class="nomefunc"><?php echo $_SESSION["nomefuncionario"]; ?></div>
</div>
<div id="boxflashpedidos">
DIGITE QTD EO CODIGO DO PRATO:
	<form action="index.php?link=19" method="post" enctype="multipart/form-data" name="form1" id="form1">    	
    	Cod. Prato: <input name="txt_prato" type="text" id="txt_prato" size="50" />
        <br />
        Qtd: <input name="txt_qtd" type="text" value="1" id="txt_qtd" size="10" />
        <br />
        <input name="txt_card" type="hidden" id="txt_card" value="<?php echo $txt_card; ?>" />
        <input name="txt_mesa" type="hidden" id="txt_mesa" value="<?php echo $txt_mesa; ?>" />
        <input type="submit" name="Submit" value="Entrar" />
    </form>
</div>
<a href="index.php?link=12">Sair do Painel</a>