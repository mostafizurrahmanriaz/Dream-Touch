<?php
if(isset($_FILES['image'])){
  $name = $_FILES['image']['name'];
  $tmp_name = $_FILES['image']['tmp_name'];
  $size = $_FILES['image']['size'];
  $error = $_FILES['image']['error'];
  //Upload file
  $percent = 0.5;
  $file=$_FILES['image']['tmp_name'];
  list($width,$height)=getimagesize($file);
    $nwidth= $width*$percent;	
    $nheight= $height*$percent;
  $newimage=imagecreatetruecolor($nwidth,$nheight);
  if($_FILES['image']['type']=='image/jpeg'){
    $source=imagecreatefromjpeg($file);
    imagecopyresized($newimage,$source,0,0,0,0,$nwidth,$nheight,$width,$height);
    $file_name= $name;
    imagejpeg($newimage,'../pictures/comment/'.$file_name, 40);
  }elseif($_FILES['image']['type']=='image/png'){
    $source=imagecreatefrompng($file);
    imagecopyresized($newimage,$source,0,0,0,0,$nwidth,$nheight,$width,$height);
    $file_name=$name;
    imagejpeg($newimage,'../pictures/comment/'.$file_name, 40);
  }
//
}
?>