<?php
$curso ="PHP";
function mostraCurso(){
    
   global $curso;
   echo"$curso";
}

mostraCurso()
?>