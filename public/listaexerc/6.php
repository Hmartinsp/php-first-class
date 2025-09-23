<?php
function calcularMedia($n1, $n2, $n3) {
    $m = ($n1 + $n2 + $n3) / 3;
    return $m;
}

function verificarSituacao($m) {
    if ($m >= 7) {
        return "Aprovado";
    } else {
        return "Reprovado";
    }
}

?>
<form method="post">
    <label>Digite o primeiro número:</label>
    <input type="number" name="n1" required><br><br>

    <label>Digite o segundo número:</label>
    <input type="number" name="n2" required><br><br>

    <label>Digite o terceiro número:</label>
    <input type="number" name="n3" required><br><br>

    <button type="submit">Calcular Média</button>
</form>
<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $n1 = $_POST['n1'];
    $n2 = $_POST['n2'];
    $n3 = $_POST['n3'];
 echo" A media deste aluno é de " .calcularMedia($n1,$n2,$n3);
 $m= calcularMedia($n1,$n2,$n3);
 echo " <br> Este aluno esta " .verificarSituacao($m);}
 

?>


