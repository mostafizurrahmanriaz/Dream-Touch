<?php
require("../db.php");
error_reporting(0);
if(isset($_POST['comment_react'])){
  $react = $_POST['comment_react'];
  $who = $_POST['person'];
  $select = mysqli_query($db, "SELECT * FROM `comment_react` WHERE comment = $react AND person = $who");
  $row = mysqli_num_rows($select);
  $found = mysqli_fetch_array($select);
  if($row>0){
    if($found['react'] == 1){
        $up = mysqli_query($db, "UPDATE `comment_react` SET `react` = 0 WHERE comment = $react AND person = $who");
      }else{
        $up = mysqli_query($db, "UPDATE `comment_react` SET `react` = 1 WHERE comment = $react AND person = $who");
      }
  }else{
    $insert = mysqli_query($db, "INSERT INTO `comment_react`(`comment`, `person`, `react`) VALUES ($react, $who, 1)");
  }

  //render
  $sevenUp = mysqli_query($db,"SELECT SUM(react) FROM comment_react WHERE comment = $react");
  $fresh = mysqli_fetch_array($sevenUp);
  $counter = $fresh[0];
  if($found['react'] == 1){
    ?>
  <span style="font-size: 12px;"><?php if($counter>=1000000000000) echo round(($counter/1000000000000),1).'T';else if($counter>=1000000000) echo round(($counter/1000000000),1).'B';else if($counter>=1000000) echo round(($counter/1000000),1).'M';else if($counter>=1000) echo round(($counter/1000),1).'K';else if($counter<=999 && $counter>0) echo $counter;?></span>
    <?php
    if($fresh[0]>0){
      ?>
    <img src="pictures/like.png" width="15px" alt="">
    <?php
    }
  }else{
  ?>
<span style="font-size: 12px;"><?php if($counter>=1000000000000) echo round(($counter/1000000000000),1).'T';else if($counter>=1000000000) echo round(($counter/1000000000),1).'B';else if($counter>=1000000) echo round(($counter/1000000),1).'M';else if($counter>=1000) echo round(($counter/1000),1).'K';else if($counter<=999 && $counter>0) echo $counter;?></span> <img src="pictures/like.png" width="15px" alt="">
  <?php
  }
}
?> 