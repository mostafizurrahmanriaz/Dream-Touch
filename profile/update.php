<?php
require('../db.php');
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
  }
if(isset($_POST['user'])){
$holder = $_POST['user'];
$array = $_POST['form'];
$name = test_input($array[0]);
$email = test_input($array[1]);
$addr = test_input($array[2]);
$work = test_input($array[3]);
$birth = test_input($array[4]);
$bio = test_input($array[5]);
$select = mysqli_query($db, "SELECT * FROM `user` WHERE email = '$email' && NOT user_id = $holder && email != ''") or die("not select 1");
if(strlen($name)<1){
echo 'Please enter your name';
}elseif(mysqli_num_rows($select)>0){
echo 'Email already exits';
}else{
$update = mysqli_query($db, "UPDATE user SET name = '$name', email='$email' WHERE user_id = $holder") or die("not update 1");
$s = mysqli_query($db, "SELECT * FROM info WHERE user = $holder") or die("not select 2");
if(mysqli_num_rows($s)>0){
$update = mysqli_query($db, "UPDATE info SET address = '$addr', work='$work', bio ='$bio', birthday = '$birth' WHERE user = $holder") or die("not update 2");
}else{
$insert = mysqli_query($db, "INSERT INTO `info`(`user`, `address`, `work`, `birthday`, `bio`) VALUES ($holder,'$addr','$work','$birth','$bio')") or die("not insert");
}
echo 'Success';
  }
}
?>