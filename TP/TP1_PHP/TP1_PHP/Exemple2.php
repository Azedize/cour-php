<table border="1" align="center" width="300">
<?php for($ligne=1;$ligne<10;$ligne++){
    $couleur="blue";
    if($ligne%2==0)
        $couleur="green";
    ?>
<tr bgcolor="<?=$couleur?>">
<?php 
for($i=1;$i<=5;$i++){
    
?>
<th>C<?=$i.$ligne?></th>
<?php 
}
?>
</tr>
<?php } ?>
</table>