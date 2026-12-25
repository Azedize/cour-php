<center>Date d'achat : <?=$_POST['date'] ?>
    <br>
Nombre de produits : <?=$_POST['nbr_prd'] ?>

<form action="affichage.php" method="post">
<table>
    <tr>
        <td colspan="2">
      <?php for($i=0;$i<$_POST['nbr_prd'];$i++){ ?>      
            <fieldset>
                <legend>Produit <?=$i?></legend>
                <table>
                    <tr>
                        <td>Référence</td>
                        <td><input type="text" name="produit[<?=$i?>][reference]" id=""></td>
                    </tr>
                    <tr>
                        <td>Designation</td>
                        <td><input type="text" name="produit[<?=$i?>][designation]" id=""></td>
                    </tr>
                    <tr>
                        <td>Prix unitaire</td>
                        <td><input type="text" name="produit[<?=$i?>][prix_unitaire]" id=""></td>
                    </tr>
                    <tr>
                        <td>Quantité achetée</td>
                        <td><input type="text" name="produit[<?=$i?>][qte_achetee]" id=""></td>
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