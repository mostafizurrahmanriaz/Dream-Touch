<?php 
require('db.php');
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
  }
error_reporting(0);
$Crow = $_COOKIE['token'];
$store = $Crow;
$sql = "SELECT * FROM user WHERE u_id='$store'";
$query = mysqli_query($db, $sql);
$high = mysqli_num_rows($query);
$full = mysqli_fetch_array($query);
$holder = $full['user_id'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Dream Touch Way - Smart Business Service Provider Platform. We are working for the betterment of humans life. We have many types of services, Especially mobile recharge, local shop, online shop, air ticket, bus ticket, Hotel Booking ride sharing, blood donation services etc." />
<link rel="preload" href="Stylesheet/onepageTab.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<link rel="preload" href="Stylesheet/menu.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<link rel="preload" href="Stylesheet/emoji.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<link rel="preload" href="Stylesheet/custom.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<link rel="preload" href="fontawesome/css/all.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
<script src="Script/custom.js" async></script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<title>Dream Tocuh Way</title>
</head>
<body id="main-doc-body">
<?php 
include "Divided/separate.php";
if(isset($_GET['status']) != 'active'){
    include "Divided/onepageTab.php";
    include "Divided/custom_js.php";
    include "Divided/custom_services.php"; 
?>
    <!--js-->
<script src="Script/onepageTab.js" async></script>
    <?php
}else{
include "social/status.php";
}
?>
<br><br>
</body>
</html> 
