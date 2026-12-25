<center>Date d'achat : <?=$_POST['date'] ?>
    <br>
Nombre de produits : <?=$_POST['nbr_prd'] ?>

<form action="affichage.php?nbr=<?=$_POST['nbr_prd']?>" method="post">
<table>
    <tr>
        <td colspan="2">
      <?php for($i=1;$i<=$_POST['nbr_prd'];$i++){ ?>      
            <fieldset>
                <legend>Produit <?=$i?></legend>
                <table>
                    <tr>
                        <td>Référence</td>
                        <td><input type="text" name="reference<?=$i?>" id=""></td>
                    </tr>
                    <tr>
                        <td>Designation</td>
                        <td><input type="text" name="designation<?=$i?>" id=""></td>
                    </tr>
                    <tr>
                        <td>Prix unitaire</td>
                        <td><input type="text" name="prix_unitaire<?=$i?>" id=""></td>
                    </tr>
                    <tr>
                        <td>Quantité achetée</td>
                        <td><input type="text" name="qte_achetee<?=$i?>" id=""></td>
                    </tr>
                </table>
            </fieldset>
        <?php } ?>
        </td>
    </tr>
    <tr>
        <th><input type="submit" value="Envoyer"></th>
        <th><input type="reset" value="Annuler"></th>
    </tr>
</table>

</form>
</center>