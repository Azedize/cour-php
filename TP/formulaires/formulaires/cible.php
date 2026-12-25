<center>
    <h1>Je suis la page cible</h1>
</center>
<?php
var_dump($_GET,$_POST);
echo "Somme: ".$_GET['som']."<br>";
echo "Nom: ".$_POST['nom']."<br>";
echo "Prénom: ".$_POST['prenom']."<br>";
echo "Code: ".$_POST['code']."<br>";
echo "valeur btn: ".$_POST['btn']."<br>";
?>