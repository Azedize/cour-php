<?php
$password="67890";
$pass_h=password_hash($password,PASSWORD_DEFAULT);
echo $pass_h;
?>
