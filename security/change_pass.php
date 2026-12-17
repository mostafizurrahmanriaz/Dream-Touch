<?php
require('../db.php');
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
  }
if(isset($_POST['user'])){
$holder = test_input($_POST['user']);
$pass1 = test_input($_POST['pass1']);
$pass2 = test_input($_POST['pass2']);
$pass3 = test_input( $_POST['pass3']);
$select = mysqli_query($db, "SELECT * FROM `user` WHERE user_id = $holder") or die("not select");
$arr = mysqli_fetch_array($select);
$v = password_verify($pass1, $arr['pass']);
$hash = password_hash($pass2, PASSWORD_BCRYPT);
if($pass1 != $v){
echo 'Wrong current password';
}elseif($pass2!=$pass3){
echo 'Password does not match';
}else{
$update = mysqli_query($db, "UPDATE user SET pass = '$hash' WHERE user_id = $holder") or die("not update");
echo 'Success';
}
}
?>