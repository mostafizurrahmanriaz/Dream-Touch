<?php
require("../db.php");
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
  }
if(isset($_POST['user'])){
$holder = $_POST['user'];
$phone = test_input($_POST['phone']);
$amount = test_input($_POST['amount']);
$offer = test_input($_POST['id']);
$time = time();
$sql = mysqli_query($db, "INSERT INTO `offer_data`(`user`, `offer`, `phone`, `time`, `status`) VALUES ($holder, $offer, $phone, $time, 'Pending')");
$up = mysqli_query($db, "UPDATE `user` SET `stock`= `stock`-$amount WHERE user_id = $holder");
echo "success";
}
?>