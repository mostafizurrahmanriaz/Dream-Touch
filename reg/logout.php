<?php 
   setcookie("token", '', time()-86400*60, '/', null, null, true);
header('location: ../index.php');
?>