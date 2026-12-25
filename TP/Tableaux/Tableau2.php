<?php 
// Tableau indexé
$T[1]=10;
$T[]="SLIMANI";
$T[3]="Tanger";
$T[]="Maroc";
$T[10]="Femme";
$T[20]=15;
$k=0;
for($i=0;$i<count($T);$k++)
    if(isset($T[$k]))
        {
        echo $T[$k]."<br>";
        $i++;
        }
?>