<?php
require('../db.php');
if(isset($_POST['type'])){
   $amount = $_POST['amount'];
   $phone = $_POST['phone'];
   $type = $_POST['type'];
   $store = $_POST['user_id'];
   $id = $_POST['id'];
   $okay = "SELECT * FROM user WHERE u_id ='$id'";
   $miss = mysqli_query($db, $okay);
   $dot = mysqli_fetch_array($miss);
   $stock = $dot['stock'];
   $wanted = "SELECT * FROM user WHERE phone ='$phone'";
   $egg = mysqli_query($db, $wanted);
   $will = mysqli_num_rows($egg);
   $dream = mysqli_fetch_array($egg);
   $name1 = $dream['name'];
  if($type === 'Earning Balance'){
if($amount<10 || $dot['wallet']<$amount){
echo "not enough balance";
}else{
       mysqli_query($db, "INSERT INTO transfer (user_id, amount, phone, method, name) VALUES ('$store', '$amount',  '$phone', '$type', 'Self')");
       mysqli_query($db, "UPDATE `user` SET `stock`= `stock`+$amount, `wallet`= `wallet`-$amount WHERE `user_id`='$store'");
echo "success";
    }
}else{

if($will <= 0){
echo 'Anyone Not Register By This Number';
}else{
     if($dot['phone'] === $phone){
echo 'Plese Choose Another number';
     }else{
if($amount<10 || $stock<$amount){
echo "not enough balance";
}else{
       mysqli_query($db, "UPDATE `user` SET `stock`= `stock`+$amount WHERE `phone`='$phone'");
       mysqli_query($db, "INSERT INTO transfer (user_id, amount, phone, method, name) VALUES ('$store', '$amount',  '$phone', '$type', '$name1')");
       mysqli_query($db, "UPDATE `user` SET `stock`= `stock`-$amount WHERE `user_id`='$store'");
echo "success"; 
}
}
}
}
}
mysqli_close($db);
?>