<?php 
$lignes=file("Clients.txt");
foreach($lignes as $ligne){
   $T=explode("#",$ligne);
  $Clients[]=array('code'=>$T[0],'Nom'=>$T[1],'Prenom'=>$T[2]);
}
var_dump($Clients);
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