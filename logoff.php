<?php
session_start();

unset($_SESSION["cliente"]);

echo "
<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=1'>
<script type \"text/JavaScript\">
alert(\"Voce saiu de nosso sistema com sucesso, agora je pode fechar o navegador com seguranca.\");
</script>
<script type = 'text/javascript'> location.href = 'index.php'</script>";

?>
