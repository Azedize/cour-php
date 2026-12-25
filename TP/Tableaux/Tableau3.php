<?php 
// Tableau indexé
// $T=[1=>10,"SLIMANI","Tanger","Maroc",10=>"Femme",20=>15];
$T=array(1=>10,"SLIMANI","Tanger","Maroc",10=>"Femme",20=>15);

$k=0;
for($i=0;$i<count($T);$k++)
    if(isset($T[$k]))
        {
        echo $T[$k]."<br>";
        $i++;
        }
?>