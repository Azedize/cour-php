<!-- affiche les données reçues -->
<?php

var_dump($_POST);

if ($_POST) {

    echo "<h2>Données reçues :</h2>";
    echo "<p><strong>Nom :</strong> " . $_POST['nom'] . "</p>";
    echo "<p><strong>Email :</strong> " . $_POST['email'] . "</p>";
    echo "<p><strong>Sexe :</strong> " . $_POST['sexe'] . "</p>";
    echo "<p><strong>Langues parlées :</strong> " . implode(", ", $_POST['languages']) . "</p>";
    echo "<p><strong>Spécialité :</strong> " . $_POST['specialite'] . "</p>";
    echo "<p><strong>Adresse :</strong> " . $_POST['Adresse'] . "</p>";

}
?>