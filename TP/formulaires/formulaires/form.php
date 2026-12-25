<?php
$x=5;
$y=12;
$som=$x+$y;
?>

<form action="cible.php?som=<?=$som?>" method="post">
Enrez votre nom: <input name="nom"> 
Entrez votre prénom <input name="prenom">
<input type="hidden" name="code" value="C014523">
Age <input type="text" value="<?=$y?>">
Entrez votre ville <input type="text">
<input type="submit" name="btn" value="Transmettre">    
</form>
