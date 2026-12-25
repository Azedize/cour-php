<?php
$produits=$_POST['produit'];
for($i=0;$i<count($produits);$i++)
    for($j=$i+1;$j<count($produits);$j++)
      if($produits[$i]['qte_achetee']>$produits[$j]['qte_achetee'])
        {
        $Prd=$produits[$i];
        $produits[$i]=$produits[$j];
        $produits[$j]=$Prd;
        }
?>

<table align="center" border="2">
    <tr>
        <th>Référence</th>
        <th>Désignation</th>
        <th>Prix unitaire</th>
        <th>Quantité Achetée</th>
    </tr>
<?php for($i=0;$i<count($produits);$i++){
    if($produits[$i]['qte_achetee']<=2)
         $couleur="red";
         else if($produits[$i]['qte_achetee']<10)
                $couleur="blue";
               else
                $couleur="green";

    ?>
    <tr bgcolor="<?=$couleur?>">
        <td><?=$produits[$i]['reference']?></td>
        <td><?=$produits[$i]['designation']?></td>
        <td><?=$produits[$i]['prix_unitaire']?></td>
        <td><?=$produits[$i]['qte_achetee']?></td>
    </tr>
<?php } ?>
</table>