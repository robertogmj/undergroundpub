<?php

session_start();

include "conexao.php";

?>
<div id="formcadastro">
	<div id="topoformcadastro">Cadastro de Clientes</div>
	<form action="op_cliente.php" method="post" enctype="multipart/form-data" name="formcad" id="formcad" >
	  <div id="input_cadastro">
        	Nome: <input name="txt_nome_cliente" type="text" id="txt_nome_cliente" value="<?php echo $nome_cliente; ?>" size="50" style="font-size:18px;" />
       	</div>
  <div id="input_cadastro">
        	Celular: <input name="txt_cel_cliente" type="text" id="txt_cel_cliente" value="<?php echo $cel_cliente; ?>" size="50" style="font-size:18px;" />
        </div>        
      <div id="input_cadastro">
        	email: <input name="txt_email_cliente" type="text" id="txt_email_cliente" value="<?php echo $email_cliente; ?>" size="50" style="font-size:18px;" />
      </div>
        <div id="input_cadastro">
        	Sexo: <label><input type="radio" class="checkbox" name="txt_sexo_cliente" value="M" id="sexo_0" />  Masculino   </label>   
        	    <label><input type="radio" class="checkbox" name="txt_sexo_cliente" value="F" id="sexo_1" />   Feminino</label>
      </div>
  <div id="submit_cadastro">
        	<input type="submit" name="Submit" value="   Cadastrar   " style="font-size:20px;" />
        </div> 
		<input name="acao" type="hidden" id="acao" value="Cadastrar" />
	</form>
</div>