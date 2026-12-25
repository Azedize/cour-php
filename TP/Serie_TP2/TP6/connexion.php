<?php
$contenu_json=file_get_contents("utilisateurs.json");
$utilisateurs=json_decode($contenu_json,true);
$login_form=$_POST['login'];
$password_form=$_POST['password'];
$etat_cnx=false;
foreach($utilisateurs as $user)
    if($user['login']==$login_form && password_verify($password_form,$user['password']))
     {
       $etat_cnx=true;
      break;
     }
     if($etat_cnx==true)
        echo "connexion OK";
    else
        echo "Erreur de connexion !!!";
        

?>