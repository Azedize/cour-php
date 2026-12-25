<?php
//notion de référence
$a=10;
$b=&$a; // $b fait référence à $a
$a=20;
echo $b;
?>