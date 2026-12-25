<?php 
// Tableau indexé
$T=array(1=>10,"SLIMANI","Tanger","Maroc",10=>"Femme",20=>15);
// foreach($T as $valeur)
//     echo $valeur."<br>";

//$T=array_values($T);
foreach($T as $indice=>$valeur)
    echo $indice.": ".$valeur."<br>";
?>