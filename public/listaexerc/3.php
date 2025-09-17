<?php
function mais($n1, $n2,) {
    $t = $n1 + $n2;
    echo "A Soma destes numero é: $t";
}

mais(2, 2);

function maisreturn($n1, $n2){
    $t= $n1 + $n2;
    return $t;

}
echo "<br> A soma destes numeros é " .maisreturn(2,2);
?>