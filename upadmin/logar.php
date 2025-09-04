<?php
include "conexao.php"; 
session_start();
?>

<?php 
$txt_admin = mysql_escape_string($_POST["txt_admin"]);
$txt_senha = mysql_escape_string($_POST["txt_senha"]); 

 $sql = "SELECT * FROM administrador where login ='$txt_admin' and senha= '$txt_senha'";
 $resultado = mysql_query($sql);
 if ( mysql_num_rows($resultado) > 0)
 {
 	$_SESSION["txt_admin"] = $txt_admin;
	$_SESSION["txt_senha"] = $txt_senha;
	$_SESSION["txt_user"] = Administrador;
	print "<script type = 'text/javascript'> location.href = 'index.php'</script>";
	$linha = mysql_fetch_array($resultado);		 	
	$admin[LOGIN]		=	$admin[login];
	$_SESSION[admin] = $admin;
 } else {
	unset($_SESSION["txt_admin"]);
	unset($_SESSION["txt_senha"]);
	print "<script type = 'text/javascript'> location.href = 'login.php'</script>";
 }



?>



</body>



</html>



