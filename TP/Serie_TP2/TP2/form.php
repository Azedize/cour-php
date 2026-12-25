<table width="500" align="center">
    <tr>
        <td>
<fieldset>
    <legend>
        Informations Personnelles
    </legend>
<form action="cible.php" method="post">
<table>
    <tr>
        <td>Nom</td>
        <td><input type="text" name="nom" id=""></td>
    </tr>
    <tr>
        <td>Sexe</td>
        <td>
            F <input type="radio" name="sexe" value="Féminin" checked>
            M <input type="radio" name="sexe" value="Masculin">
        </td>
    </tr>
    <tr>
        <td>Langues</td>
        <td>
            Ar <input type="checkbox" name="lang[]" value="Arabe" checked>
            Fr <input type="checkbox" name="lang[]" value="Français">
            Esp <input type="checkbox" name="lang[]" value="Espagnol">
            Ang <input type="checkbox" name="lang[]" value="Anglais">

        </td>
    </tr>
    <tr>
        <td>Spécialité</td>
        <td>
            <select name="specialite" id="">
                <option value="Informatique">Informatique</option>
                <option value="Management">Management</option>
                <option>Télécommunication</option>
                <option value="Logistique">Logistique</option>
            </select>
        </td>
    </tr>
    <tr>
        <td>Adresse</td>
        <td>
            <textarea name="adresse">votre adresse</textarea>
        </td>
    </tr>
    <tr>
        <td><input type="submit" value="Envoyer"></td>
        <td><input type="reset" value="Annuler"></td>
    </tr>
</table>
</form>
</fieldset>  
        </td>
    </tr>
</table>