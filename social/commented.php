<?php
require("../db.php");
error_reporting(0);
function validation($data){
$data = mysqli_real_escape_string($GLOBALS['db'], $data);
return $data;
}
if(isset($_POST['comment'])){
    $image = validation($_POST['image']);
    $sticker = validation($_POST['sticker']);
    $text = $_POST['comment'];
    $u_id = validation($_POST['user']);
    $status = validation($_POST['status_no']);
    $time = time();
    $sql = mysqli_query($db, "INSERT INTO `comment` (`u_id`,`text`, `sticker`, `image`,`time`, `status_no`) VALUES ('$u_id','$text', '$sticker', '$image', $time, $status)");

  //select comment
  $fetch = mysqli_query($db, "SELECT * FROM comment WHERE status_no = $status order by id DESC");
  if(mysqli_num_rows($fetch)>0){
  while($room = mysqli_fetch_array($fetch)){
  $pro = mysqli_query($db, "SELECT * FROM user WHERE user_id = $room[1]");
  $op = mysqli_fetch_array($pro);
?>
<!--user comment-->
<div id="<?php echo $room['id']; ?>">
<div class="c-flex">
<img src="pictures/user.png" width="40px" height="40px" class="avatar" alt="">
<div class="u-speech">
  <h4 style="margin-bottom: 6px;"><b><?php echo $op['name']; ?></b></h4>
<?php
  if($room['text']!= null){
    // strip tags to avoid breaking any html
  $string = strip_tags($room['text']);
  if (strlen($string) > 200) {
  
      // truncate string
      $stringCut = substr($string, 0, 500);
      $endPoint = strrpos($stringCut, ' ');
  
      //if the string doesn't contain any space then it will cut without word basis.
      $string = $endPoint? substr($stringCut, 0, $endPoint) : substr($stringCut, 0);
      $string .= "... <a onclick=fullTxt($room[id])><b>See More</b></a>";
  }
  echo "<span>$string</span><br>";
    }
 if($room['sticker']!=null){
?>
<img style="margin-top: 6px;" src="<?php echo $room['sticker']; ?>" width="100px" alt="">
<?php
 }
 if($room['image']!=null){
   ?>
<img style="margin-top: 6px;object-fit: cover;width: 100%;" src="pictures/comment/<?php echo $room['image']; ?>" alt="Comment image">
   <?php
 }
?>
</div>
</div>
<span class="c-times c-ex"><?php $time = $room['time']; $diff	 = time() - $time;$sec	 = $diff; $min	 = round($diff / 60 ); $hrs	 = round($diff / 3600); $days	 = round($diff / 86400 );$weeks	 = round($diff / 604800); $mnths	 = round($diff / 2600640 ); $yrs	 = round($diff / 31207680 ); if($sec <= 60) { echo "Just now"; }else if($min <= 60) { if($min==1) { echo "one minute"; } else { echo "$min minutes"; } } else if($hrs <= 24) { if($hrs == 1) { echo "an hour"; } else { echo "$hrs hours"; } } else if($days <= 7) { if($days == 1) { echo "Yesterday"; } else { echo "$days days"; } } else if($weeks <= 4.3) { if($weeks == 1) { echo "a week"; } else { echo "$weeks weeks"; } } else if($mnths <= 12) { if($mnths == 1) { echo "a month"; } else { echo "$mnths months"; } } else { if($yrs == 1) { echo "one year"; } else { echo "$yrs years"; } }  ?></span>
<?php
  $easy = mysqli_query($db, "SELECT * FROM comment_react WHERE comment = $room[0]");
  $hard = mysqli_fetch_array($easy);
if($hard['react']>0){
?>
<button onclick="c_like(<?php echo $room['id']; ?>)" class='c-ex <?php echo $room['id']; ?> c-react'>Like</button>
<?php
}else{
?>
<button onclick="c_like(<?php echo $room['id']; ?>)" class='c-ex <?php echo $room['id']; ?>'>Like</button>
<?php
}
?>
<span class="c-ex">Reply</span>
<div class="comment-react-counter"><?php 
//react count
$sevenUp = mysqli_query($db,"SELECT SUM(react) FROM comment_react WHERE comment = $room[id]");
$fresh = mysqli_fetch_array($sevenUp);
$counter = $fresh[0];
if($counter>0){
  ?>
<span style="font-size: 12px;"><?php if($counter>=1000000000000) echo round(($counter/1000000000000),1).'T';else if($counter>=1000000000) echo round(($counter/1000000000),1).'B';else if($counter>=1000000) echo round(($counter/1000000),1).'M';else if($counter>=1000) echo round(($counter/1000),1).'K';else if($counter<=999 && $counter>0) echo $counter;?></span>
<?php if($fresh[0]>0){ ?>
<img src="pictures/like.png" width="15px" alt="">
<?php 
} 
}
?>
</div>
</div>
<br>
<?php 
  }
  }else{
    ?>
    <div class="no-comment"><span>No comment</span> <i style="color: #8a8a8a;" class="fas fa-comment-slash"></i></div>
    <?php
  }
?>
</div>
<?php 
if(isset($_GET['response'])){
  $response = $_GET['response'];
  $future = mysqli_query($db, "SELECT * FROM comment WHERE status_no = $response order by id DESC");
  $rock = mysqli_fetch_array($future);
  echo $rock['id'];
}
}
?>