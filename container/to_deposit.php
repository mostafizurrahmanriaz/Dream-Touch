<?php 
require('../db.php');
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
  }
if(isset($_POST['trnx'])){
$sender_number = test_input($_POST['number']);
$trnx_id = test_input($_POST['trnx']);
$amount = test_input($_POST['amount']);
$store = test_input($_POST['id']);
$method = test_input($_POST['method']);
$choose = "SELECT * FROM user WHERE u_id='$store'";
$sql = mysqli_query($db, $choose);
$fetch = mysqli_fetch_array($sql);
$main_id = $fetch['user_id'];
$check = strlen($sender_number);
if($check !== 11){
echo "Phone number must be 11 digit";
}else{
 mysqli_query($db, "INSERT INTO payment (user_id, sender_number, trnx_id, amount, method, status)VALUES('$main_id','$sender_number', '$trnx_id', '$amount', '$method', 'Pending')")or die ("somting wrong");   
echo "success";
 exit;
}

}
mysqli_close($db);
?>