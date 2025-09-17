<?php
function calcularMedia($n1, $n2, $n3) {
    $m = ($n1 + $n2 + $n3) / 3;
    echo "A média das notas é:  $m";
}

calcularMedia(8, 7.5, 9);
?>