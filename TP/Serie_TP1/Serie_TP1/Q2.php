<?php
$contenu=file(".env");
// for($i=0;$i<count($contenu);$i++){
// $T=explode(":",$contenu[$i]);
// $infos_cnx[$i]=$T[1];
// }

for($i=0;$i<count($contenu);$i++){
$infos_cnx[$i]=explode(":",$contenu[$i])[1];
}

$adr_serveur= $infos_cnx[0];
$nom_user= $infos_cnx[1];
$password= $infos_cnx[2];
$dbname=$infos_cnx[3];

echo "$adr_serveur - $nom_user - $password - $dbname";


//connexion_BD($adr_serveur,$nom_user,$password,$dbname);
?>