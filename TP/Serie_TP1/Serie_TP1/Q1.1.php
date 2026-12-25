<?php $A=0;      
$T=array($A++=>"Janvier",$A=>"Février","Mars",$A++=>"Avril"); 

foreach($T as $i=>$val)
    echo "$i: ".$val."<br>";

$Clients=array( 
    ["code"=>"123","Nom"=>"Alami","Prenom"=>"Salima"], 
    array("code"=>"124","Nom"=>"MOHTADI","Prenom"=>"Samir"), 
    array("code"=>"125","Nom"=>"ANDALOUSSI","Prenom"=>"Karim")  
);  

/*for($i=0;$i<count($Clients);$i++)
    //echo $Clients[$i]['code']." ".$Clients[$i]['Nom']." ".$Clients[$i]['Prenom']."<br>";
 echo "{$Clients[$i]['code']} {$Clients[$i]['Nom']} {$Clients[$i]['Prenom']} <br>";
*/


// foreach($Clients as $client)
//      echo "{$client['code']} - {$client['Nom']} - {$client['Prenom']} <br>";
foreach($Clients as $client)
    {
        foreach($client as $item)
          echo "$item ";
    echo "<br>";
    }

    // $T=array("Etudiant1"=>array(10,'Alami',['CC1'=>12,'CC2'=>14,'examen'=>18]),
    //          "Etudiant2"=>array(20,'OUAHABI',['CC1'=>7,'CC2'=>20,'examen'=>19])
    //          );

?>   