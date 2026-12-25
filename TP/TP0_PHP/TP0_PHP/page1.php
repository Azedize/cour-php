<html>
  <head>
   <title>
    premier exemple
   </title>
  </head> 

<body>
    <h1>Exemple</h1>
    <center>

   </center>
<?php
     $a=5;
     $b=$a;
     $c=$a+$b;
     $R=$c>$a && $a==$b;
     $d=date("d-m-Y");
     echo "la valeur de a est $a <br>";
     echo "la valeur de b est $b <br>";
     echo "la valeur de c est $c <br>";
     echo 'la valeur de "R" est '.$R.'<br>';
     echo 'la valeur de la date est '.$d.'<br>';
    
?>
</body>

</html>