<?php
if(isset($_FILES['image'])){
  $name = $_FILES['image']['name'];
  $tmp_name = $_FILES['image']['tmp_name'];
  $size = $_FILES['image']['size'];
  $error = $_FILES['image']['error'];
  //location
  $location = '../pictures/comment/'.$name;
  move_uploaded_file($tmp_name, $location);
  echo $name;
}
?>