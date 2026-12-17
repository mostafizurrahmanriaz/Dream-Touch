<?php
require('../db.php');
function pattern($data){
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
    }
if(isset($_POST['method'])){
$number = pattern($_POST['number']);
$amount = pattern($_POST['amount']);
$store = pattern($_POST['id']);
$method = pattern($_POST['method']);
$choose = "SELECT * FROM user WHERE u_id='$store'";
$sql = mysqli_query($db, $choose);
$fetch = mysqli_fetch_array($sql);
$main_id = $fetch['user_id'];
$name = $fetch['name'];
$check = strlen($number);
if($check !== 11){
echo "Number Must Be 11 Digit";   
}else{
    if($amount <100){
echo 'Amount Must be Over The 99'; 
    }else{
        if($fetch['wallet']<$amount){
echo 'You Have Not Enough Balance';  
        }else{
if($fetch['wallet'] <100){
echo 'Your Balance Must Be gather than 99 Tk';  
}else{
    mysqli_query($db, "INSERT INTO withdraw (user_id, number, name, amount, method, status)VALUES('$main_id','$number','$name', '$amount', '$method', 'Pending')")or die ("somting wrong");   
    mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`-$amount WHERE `u_id`='$store'");
echo "success";
  exit;

}
        }
    }
}




}
mysqli_close($db);
?>