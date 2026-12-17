<?php
require('../db.php');
if(isset($_POST['pending'])){
$holder = $_POST['pending'];
include "pending.php";
}
if(isset($_POST['response'])){
$response = $_POST['response'];
$v_id = $_POST['v_id'];
$user_id = $_POST['user_id'];
$unique = $_POST['unique'];
$amount = $_POST['balance'];
$stock = $_POST['stock'];
$choose = "SELECT * FROM vendor WHERE id=$v_id";
$fire = mysqli_query($db, $choose);
$find = mysqli_fetch_array($fire);
$percent = $find['discount'];
$execute = $amount*$percent/100;
if($response == 'reject'){
mysqli_query($db, "UPDATE `user_request` SET `status` = 'reject' WHERE `id`=$unique");
echo "200";
}elseif($stock <=0 || $stock<$execute){
echo "400";
}else{
include "discount.php";
echo "200";
}
}
if(isset($_POST['select'])){
$holder = $_POST['select'];
include "pending.php";
}
if(isset($_POST['vendor_history'])){
$holder = $_POST['vendor_history'];
include "vendor_history.php";
}
if(isset($_POST['user_history'])){
$holder = $_POST['user_history'];
include "user_history.php";
}
if(isset($_POST['Details'])){
$unique = $_POST['Details'];
include "Details.php";
}
if(isset($_POST['row'])){
$holder = $_POST['row'];
$page = $_POST['page'];
include "row.php";
}
if(isset($_POST['vReport'])){
$holder = $_POST['vReport'];
include "vReport.php";
}
if(isset($_POST['status'])){
$holder = $_POST['status'];
include "status.php";
    }
?>