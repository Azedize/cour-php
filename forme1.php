<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <center>

    <table width="450px" >
        <tr>
            <td>
                <fieldset>
                    <legend>Formulaires</legend>
                    <table>
                        <form action="traitement.php" method="post">
                            <tr>
                                <td><label for="nom">Nom :</label></td>
                                <td><input type="text" id="nom" name="nom"></td>
                            </tr>
                            <tr>
                                <td><label for="email">Email :</label></td>
                                <td><input type="email" id="email" name="email"></td>
                            </tr>
                            <tr>
                                <td><label for="Sexe">Sexe :</label></td>
                                <td>
                                    M : <input type="radio" name="sexe" value="M" checked>
                                    F : <input type="radio" name="sexe" value="F">
                                </td>
                            </tr>
                            <tr>
                                <td> <label for="languages">Langues parlées :</label></td>
                                <td>
                                   FR <input type="checkbox" name="languages[]" value="français">
                                    AN <input type="checkbox" name="languages[]" value="anglais">
                                    ES <input type="checkbox" name="languages[]" value="espagnol">
                                    AR <input type="checkbox" name="languages[]" value="arabe" checked>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="specialite">Spécialité :</label></td>
                                <td>
                                    <select  name="specialite">
                                    <option value="Informatique">Informatique</option>
                                    <option value="Mathématiques">Mathématiques</option>
                                    <option value="Physique">Physique</option>
                                    <option value="Chimie" selcted>Chimie</option>
                                    <option value="Biologie">Biologie</option>
                                    <option value="Logistique">Logistique</option>

                                </select>
                            </td>
                            </tr>
                            <tr>
                                <td><label for="Adresse"> <address></address></label></td>
                                <td>
                                    <textarea name="Adresse" id="Adresse" cols="30" rows="5"></textarea>
                                </td>
                            </tr>
                            <tr>
                                <td> <input type="submit" value="Envoyer"></td>
                                <td> <input type="reset" value="Réinitialiser"></td>
                            </tr>
                    </table>
             
                </fieldset>


            </td>
        </tr>
    </table>
    </center>
</body>
</html>