<?php     
$Clients=array( 
array("code"=>"123","Nom"=>"Alami","Prenom"=>"Salima"), 
array("code"=>"124","Nom"=>"MOHTADI","Prenom"=>"Samir"), 
array("code"=>"125","Nom"=>"ANDALOUSSI","Prenom"=>"Karim") 
 );  
 ?>  
 
 <table border="1" align="center" width="500">
    <tr>
        <th>Code</th>
        <th>Nom</th>
        <th>Prénom</th>
    </tr>
    <?php for($i=0;$i<count($Clients);$i++) {?>
    <tr>
        <td><?php echo $Clients[$i]['code']?></td>
        <td><?=$Clients[$i]['Nom']?></td>
        <td><?=$Clients[$i]['Prenom']?></td>
    </tr>
<?php } 
?>


 </table>