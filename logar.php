<?php
include "conexao.php"; 
session_start();
?>

<?php 
$txt_login = mysql_escape_string($_POST["txt_login"]);
$txt_senha = mysql_escape_string($_POST["txt_senha"]); 

 $sql = "SELECT * FROM funcionario where login ='$txt_login' and senha= '$txt_senha'";
 $resultado = mysql_query($sql);
 if ( mysql_num_rows($resultado) > 0)
 {
 	$_SESSION["txt_login"] = $txt_login;
	$_SESSION["txt_senha"] = $txt_senha;	
	$sqlcat = "SELECT * FROM funcionario where login ='$txt_login' and senha= '$txt_senha'";				
	$qrycat = mysql_query($sqlcat);
	while ($linhacat = mysql_fetch_array($qrycat))
	{
	$catfuncionario = $linhacat[id_cat_funcionario] + 1;
	if($linhacat[id_cat_funcionario] == 5){
		$catfuncionario = 16;
	}
	$_SESSION["nomefuncionario"] = $linhacat[nome_funcionario];
	$_SESSION["idfuncionario"] = $linhacat[id_funcionario];
	}
	print "<script type = 'text/javascript'> location.href = 'index.php?link=$catfuncionario'</script>";
	$linha = mysql_fetch_array($resultado);		 	
	$cliente[LOGIN]		=	$linha[login];
	$_SESSION[cliente] = $cliente;
 } else {
	unset($_SESSION["txt_login"]);
	unset($_SESSION["txt_senha"]);
	print "<script type = 'text/javascript'> location.href = 'login.php'</script>";
 }



?>



</body>



</html>



