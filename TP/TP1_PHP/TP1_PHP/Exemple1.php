<table border="1" align="center" width="300">
<?php for($ligne=1;$ligne<10;$ligne++){
    ?>
<tr>
<?php 
for($i=1;$i<=5;$i++){
?>
<th>C<?php echo $ligne.$i ?></th>
<?php 
}
?>
</tr>
<?php } ?>
</table>