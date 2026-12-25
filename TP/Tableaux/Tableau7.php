<?php 
// Tableau associatif
 /*$T=["Numero"=>10,"Nom"=>"SLIMANI",
     "Ville"=>"Tanger","Pays"=>"Maroc",
     "Genre"=>"Femme","Note"=>15];
     */
$T=array("Numero"=>10,"Nom"=>"SLIMANI",
     "Ville"=>"Rabat","Pays"=>"Maroc",
     "Genre"=>"Femme","Note"=>15);

//$T=array_values($T);
//$T=array_keys($T);
foreach($T as $key=>$valeur)
    echo "$key: $valeur <br>";
?>