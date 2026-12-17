<?php
require('../db.php');
function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  $data = mysqli_real_escape_string($GLOBALS['db'], $data);
  return $data;
}
if(isset($_POST['speech'])){
  $speech = test_input($_POST['speech']);
  $color = "#ffffff"; //default
  $u_id = $_POST['u_id'];
  $why = mysqli_query($db, "SELECT * FROM `user` WHERE u_id = '$u_id'");
  $are = mysqli_fetch_array($why);
  $user_id = $are['user_id'];
  $time= time();

  // Count total files
  $countfiles = count($_FILES['images']['name']);
if($speech == '' && $countfiles<1){
header("location: ../index.php?status=active&wrong");
}else{
  // Looping all files
  for($i=0;$i<$countfiles;$i++){
    $sql = mysqli_query($db, "SELECT * FROM `status` WHERE user_id = $user_id order by id DESC");
    $fetch = mysqli_fetch_array($sql);
    $id = $fetch['id'];
    //new file name
    if($_FILES["images"]["name"][$i] != ''){
$temp = explode(".", $_FILES["images"]["name"][0]);
$newfilename = time().'_'.rand(1000, 10000). '.' . end($temp);
$temp2 = explode(".", $_FILES["images"]["name"][$i]);
$newfilename2 =time().'_'.rand(1000, 10000). '.' . end($temp2);
//Upload file
    $percent = 0.5;
    $file=$_FILES['images']['tmp_name'][$i];
    list($width,$height)=getimagesize($file);
      $nwidth= $width*$percent;	
      $nheight= $height*$percent;
    $newimage=imagecreatetruecolor($nwidth,$nheight);
    if($_FILES['images']['type'][$i]=='image/jpeg'){
      $source=imagecreatefromjpeg($file);
      imagecopyresized($newimage,$source,0,0,0,0,$nwidth,$nheight,$width,$height);
      $file_name=$newfilename2;
      imagejpeg($newimage,'../pictures/status/'.$file_name, 40);
    }elseif($_FILES['images']['type'][$i]=='image/png'){
      $source=imagecreatefrompng($file);
      imagecopyresized($newimage,$source,0,0,0,0,$nwidth,$nheight,$width,$height);
      $file_name=$newfilename2;
      imagejpeg($newimage,'../pictures/status/'.$file_name, 40);
    }
//
    }else{
      $newfilename = '';
    }
    if($fetch['date'] != time()){
      echo "not";
      $sql = mysqli_query($db, "INSERT INTO `status`(`speech`, `image`, `color`, `user_id`, `date`) VALUES ('$speech', '$newfilename2', '$color', $user_id, $time)") or die("Not insert");
    }else{
      echo "yes";
      $update = mysqli_query($db, "UPDATE `status` SET image = CONCAT(image, ' ', '$newfilename2') WHERE id = $id");
    }
  header("location: ../index.php?id=$u_id");
  }
  exit();
}
}
mysqli_close($db);
?>

