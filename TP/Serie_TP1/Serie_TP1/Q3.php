<?php 
$lignes=file("Clients.txt");
foreach($lignes as $ligne)
    $Clients[]=explode("#",$ligne);
var_dump($Clients);
//$Clients=
 ?>  
 
 <table border="1" align="center" width="500">
    <tr>
        <th>Code</th>
        <th>Nom</th>
        <th>Prénom</th>
    </tr>
    <?php for($i=0;$i<count($Clients);$i++) {?>
    <tr>
        <td><?php echo $Clients[$i][0]?></td>
        <td><?=$Clients[$i][1]?></td>
        <td><?=$Clients[$i][2]?></td>
    </tr>
<?php } 
?>


 </table>