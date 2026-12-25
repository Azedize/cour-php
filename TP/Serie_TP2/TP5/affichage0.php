<?php
for($i=1;$i<=$_GET['nbr'];$i++){
    echo "Reference: ".$_POST['reference'.$i];
    echo " / Désignation: ".$_POST['designation'.$i];
    echo " / Prix unitaire: ".$_POST['prix_unitaire'.$i];
    echo " / Quantité: ".$_POST['qte_achetee'.$i];
    echo "<br>";
}
?>