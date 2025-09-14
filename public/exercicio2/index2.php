<link rel="stylesheet" href="style.css">
<?php


$imagem = "filme..jpeg";


$filme = "";
$genero = "";
$mensagem = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
 
    $filme = $_POST["filme"];
    $genero = $_POST["genero"];

    
    if ($genero == "terror") {
        $mensagem = "<p style='color:red;'>Esse filme vai dar muito medo!</p>";
    } elseif ($genero == "comédia") {
        $mensagem = "<p style='color:green;'>Esse filme promete boas risadas!</p>";
    } else {
        $mensagem = "<p>Esse filme parece interessante!</p>";
    }
}
?>
<div class="container">
<?php include("cabecalho.php"); ?>



<img src="<?php echo $imagem; ?>" width="200" alt="Imagem de Filme">


<form method="post" action="index.php">
    <p>Nome do filme:</p>
    <input type="text" name="filme">

    <p>Gênero:</p>
    <input type="text" name="genero">

    <br><br>
    <input type="submit" value="Enviar">
</form>


<?php
if ($filme != "" && $genero != "") {
    echo "<p>Filme cadastrado: $filme ($genero)</p>";
    echo $mensagem;
}
?>

<?php include("rodape.php"); ?>
</div>