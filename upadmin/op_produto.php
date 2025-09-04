<?php
include "conexao.php";

$acao = $_POST["acao"];
$id = $_POST["id"];

$nome_produto 		= $_POST["txt_nome_produto"];
$valor_produto 		= $_POST["txt_valor_produto"];
$img_produto 	 	= $_POST["txt_foto"];
$descricao_produto 	= $_POST["txt_descricao_produto"];
$cat_produto 		= $_POST["txt_cat_produto"];

if ($acao == "Cadastrar"){

$nomearquivo = $_FILES['nome_arquivo']['name'];
$temporario	 = $_FILES['nome_arquivo']['tmp_name'];

if ($nomearquivo != "")
{

$nomefoto = "undergroundpub";        
// Recebe concatenado o nome da pessoa + o tempo
$auxfoto = $nomefoto.time();
// Ele faz um md5 da variavel $aux e captura os 6 primeiros caracteres
$fotogerada = substr(md5($auxfoto),0,10).".jpg";

$caminho  	 = "imagens/".$fotogerada;

// Pega extensão da imagem

	if (move_uploaded_file($temporario,$caminho)){
		$txt_foto = $fotogerada;
	}
	else
	{
		echo "erro ao enviar o arquivo";
	}
}

if($txt_foto==""){
        $txt_foto = "sem_imagem.jpg";
    }

$sql= "INSERT INTO produtos (nome_produto, valor_produto, img_produto, descricao_produto, id_catproduto) VALUES ('$nome_produto', '$valor_produto', '$txt_foto',  '$descricao_produto', '$cat_produto')";

	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
	
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=3'</script>";
}

if ($acao==Alterar){

$nomearquivo = $_FILES['nome_arquivo']['name'];
$temporario	 = $_FILES['nome_arquivo']['tmp_name'];

$nomefoto = "rtyrtyrtyrtyrtyrty";        
// Recebe concatenado o nome da pessoa + o tempo
$auxfoto = $nomefoto.time();
// Ele faz um md5 da variavel $aux e captura os 6 primeiros caracteres
$fotogerada = substr(md5($auxfoto),0,10).".jpg";

$caminho  	 = "imagens/".$fotogerada;

if ($nomearquivo != "")
{
	if (move_uploaded_file($temporario,$caminho)){
		$txt_foto = $fotogerada;
	}
	else
	{
		echo "erro ao enviar o arquivo";
	}
}

if($txt_foto==""){
        $txt_foto = "sem_imagem.jpg";
    }

	$sql = "UPDATE produtos SET
	nome_produto 			= '$nome_produto'		,
	valor_produto 			= '$valor_produto'		,
	img_produto				= '$txt_foto'			,
	id_catproduto			= '$cat_produto'		,	
	descricao_produto		= '$descricao_produto' 
	WHERE id_produto 		= '$id' ";
	mysql_query($sql) or die ("Erro:005 - Os dados não foram alterados");
	
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=3'</script>";
	
}

if ($acao == Excluir){

	$sql = "DELETE FROM produtos WHERE id_produto = '$id' ";
	mysql_query($sql);
	
	echo "<script type = 'text/javascript'> location.href = 'index.php?link=3'</script>";

}

?>