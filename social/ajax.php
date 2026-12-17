<?php
error_reporting(0);
require('../db.php');
if(isset($_POST['divId'])){
    $unique = $_POST['divId'];
$cheater = mysqli_query($db, "SELECT * FROM `status` WHERE id =$unique");
$cheater2 = mysqli_fetch_array($cheater);
echo $cheater2['speech'];
}
if(isset($_POST['u__id'])){
    $u__id = $_POST['u__id'];
    $__img = $_POST['Img'];
    $haha = mysqli_query($db, "SELECT * FROM `status` WHERE id =$u__id");
$lol = mysqli_fetch_array($haha);
$iMg = $lol['image'];
$retry = explode(" ", $iMg);
$Cc = count($retry);
echo '<i onclick="bye()" id="bye" style="font-size: 36px;margin-left: 17px;color: #616161;" class="fas fa-long-arrow-alt-left"></i>';
echo "<div id='cutDown'>";
for($i = 0; $i<$Cc; $i++){
?>
<img src="pictures/status/<?php echo $retry[$i]; ?>" width="100%">
<?php
}
echo "</div>";
}
if(isset($_POST['r'])){
    $r = $_POST['r'];
    $person = $_POST['person'];
    $select = mysqli_query($db, "SELECT * FROM `react` WHERE status = $r AND person = $person");
    $row = mysqli_num_rows($select);
    $found = mysqli_fetch_array($select);
    if($row>0){
          $up = mysqli_query($db, "UPDATE `react` SET `liked` = 0, `love` = 1, `sad` = 0, `haha` = 0, `angry` = 0, `care` = 0, `wow` = 0  WHERE status = $r AND person = $person");
    }else{
      $insert = mysqli_query($db, "INSERT INTO `react`(`status`, `person`, `love`) VALUES ($r, $person, 1)");
    }
    //react counter 
    $sevenUp = mysqli_query($db,"SELECT SUM(liked), SUM(love), SUM(haha), SUM(sad), SUM(angry), SUM(care), SUM(wow) FROM react WHERE status = $r");
$fresh = mysqli_fetch_array($sevenUp);
$counter = $fresh[0]+$fresh[1]+$fresh[2]+$fresh[3]+$fresh[4]+$fresh[5]+$fresh[6];
    ?>
<script>
var id = '<?php echo $r; ?>';
   $('#'+id+' '+'#counter').html("<?php if($fresh[0]>0){?><img src='pictures/like.png' width='15px' alt=''><?php }?><img src='pictures/love.png' width='15px' alt=''><?php if($fresh[2]>0){ ?> <img src='pictures/haha.png' width='15px' alt=''> <?php } if($fresh[3]>0){ ?> <img src='pictures/sad.png' width='15px' alt=''> <?php } if($fresh[4]>0){ ?> <img src='pictures/angry.png' width='15px' alt=''> <?php } if($fresh[5]>0){ ?> <img src='pictures/care.png' width='15px' alt=''> <?php } if($fresh[6]>0){ ?> <img src='pictures/wow.png' width='15px' alt=''> <?php } ?><h6 class='total' style='font-size: 13px;color: #6b6b6b;margin-left: 2px;'><?php if($counter>=1000000000000) echo round(($counter/1000000000000),1).'T';else if($counter>=1000000000) echo round(($counter/1000000000),1).'B';else if($counter>=1000000) echo round(($counter/1000000),1).'M';else if($counter>=1000) echo round(($counter/1000),1).'K';else if($counter<=999 && $counter>0) echo $counter;?></h6>");
</script>
<button>
<img onmouseover="LikeOver(<?php echo $r; ?>)" onclick="reactClk(<?php echo $r; ?>)" src="pictures/love.png" width="20px" alt="">
    <br>
    <span>Love</span>
</button>
    <?php
}
if(isset($_POST['u_react'])){
    $undo = $_POST['u_react'];
    $person = $_POST['person'];
 $up = mysqli_query($db, "UPDATE `react` SET `liked` = 0, `love` = 0, `sad` = 0, `haha` = 0, `angry` = 0, `care` = 0, `wow` = 0  WHERE status = $undo AND person = $person");
    ?>
    <button onmouseover="LikeOver(<?php echo $undo; ?>)" class="like" onclick="Like(<?php echo $undo; ?>)"> <i class="far fa-thumbs-up"></i>
<br>
    <span class="l-text">Like</span>
    </button>
    <?php 
 //react counter 
 $sevenUp = mysqli_query($db,"SELECT SUM(liked), SUM(love), SUM(haha), SUM(sad), SUM(angry), SUM(care), SUM(wow) FROM react WHERE status = $undo");
 $fresh = mysqli_fetch_array($sevenUp);
 $counter = $fresh[0]+$fresh[1]+$fresh[2]+$fresh[3]+$fresh[4]+$fresh[5]+$fresh[6];
     ?>
 <script>
 var id = '<?php echo $undo; ?>';
    $('#'+id+' '+'#counter').html("<?php if($fresh[0]>0){?><img src='pictures/like.png' width='15px' alt=''><?php } if($fresh[1]>0){?><img src='pictures/love.png' width='15px' alt=''><?php } if($fresh[2]>0){ ?> <img src='pictures/haha.png' width='15px' alt=''> <?php } if($fresh[3]>0){ ?> <img src='pictures/sad.png' width='15px' alt=''> <?php } if($fresh[4]>0){ ?> <img src='pictures/angry.png' width='15px' alt=''> <?php } if($fresh[5]>0){ ?> <img src='pictures/care.png' width='15px' alt=''> <?php } if($fresh[6]>0){ ?> <img src='pictures/wow.png' width='15px' alt=''> <?php } ?><h6 class='total' style='font-size: 13px;color: #6b6b6b;margin-left: 2px;'><?php if($counter>=1000000000000) echo round(($counter/1000000000000),1).'T';else if($counter>=1000000000) echo round(($counter/1000000000),1).'B';else if($counter>=1000000) echo round(($counter/1000000),1).'M';else if($counter>=1000) echo round(($counter/1000),1).'K';else if($counter<=999 && $counter>0) echo $counter;?></h6>");
 </script>
 <?php
}
if(isset($_POST['haha'])){
    $haha = $_POST['haha'];
    $person = $_POST['person'];
    $select = mysqli_query($db, "SELECT * FROM `react` WHERE status = $haha AND person = $person");
    $row = mysqli_num_rows($select);
    $found = mysqli_fetch_array($select);
    if($row>0){
          $up = mysqli_query($db, "UPDATE `react` SET `liked` = 0, `love` = 0, `sad` = 0, `haha` = 1, `angry` = 0, `care` = 0, `wow` = 0  WHERE status = $haha AND person = $person");
    }else{
      $insert = mysqli_query($db, "INSERT INTO `react`(`status`, `person`, `haha`) VALUES ($haha, $person, 1)");
    }
     //react counter 
     $sevenUp = mysqli_query($db,"SELECT SUM(liked), SUM(love), SUM(haha), SUM(sad), SUM(angry), SUM(care), SUM(wow) FROM react WHERE status = $haha");
     $fresh = mysqli_fetch_array($sevenUp);
     $counter = $fresh[0]+$fresh[1]+$fresh[2]+$fresh[3]+$fresh[4]+$fresh[5]+$fresh[6];
         ?>
     <script>
     var id = '<?php echo $haha; ?>';
        $('#'+id+' '+'#counter').html("<?php if($fresh[0]>0){?><img src='pictures/like.png' width='15px' alt=''><?php } if($fresh[1]>0){ ?><img src='pictures/love.png' width='15px' alt=''><?php } ?> <img src='pictures/haha.png' width='15px' alt=''> <?php if($fresh[3]>0){ ?> <img src='pictures/sad.png' width='15px' alt=''> <?php } if($fresh[4]>0){ ?> <img src='pictures/angry.png' width='15px' alt=''> <?php } if($fresh[5]>0){ ?> <img src='pictures/care.png' width='15px' alt=''> <?php } if($fresh[6]>0){ ?> <img src='pictures/wow.png' width='15px' alt=''> <?php } ?><h6 class='total' style='font-size: 13px;color: #6b6b6b;margin-left: 2px;'><?php if($counter>=1000000000000) echo round(($counter/1000000000000),1).'T';else if($counter>=1000000000) echo round(($counter/1000000000),1).'B';else if($counter>=1000000) echo round(($counter/1000000),1).'M';else if($counter>=1000) echo round(($counter/1000),1).'K';else if($counter<=999 && $counter>0) echo $counter;?></h6>");
     </script>
<button>
<img onmouseover="LikeOver(<?php echo $haha; ?>)" onclick="reactClk(<?php echo $haha; ?>)" src="pictures/haha.png" width="20px" alt="">
    <br>
    <span>Haha</span>
</button>
    <?php
}
if(isset($_POST['old'])){
    $old = $_POST['old'];
    $person = $_POST['person'];
    $select = mysqli_query($db, "SELECT * FROM `react` WHERE status = $old AND person = $person");
    $row = mysqli_num_rows($select);
    $found = mysqli_fetch_array($select);
    if($row>0){
          $up = mysqli_query($db, "UPDATE `react` SET `liked` = 1, `love` = 0, `sad` = 0, `haha` = 0, `angry` = 0, `care` = 0, `wow` = 0  WHERE status = $old AND person = $person");
    }else{
      $insert = mysqli_query($db, "INSERT INTO `react`(`status`, `person`, `like`) VALUES ($old, $person, 1)");
    }
//react counter 
$sevenUp = mysqli_query($db,"SELECT SUM(liked), SUM(love), SUM(haha), SUM(sad), SUM(angry), SUM(care), SUM(wow) FROM react WHERE status = $old");
$fresh = mysqli_fetch_array($sevenUp);
$counter = $fresh[0]+$fresh[1]+$fresh[2]+$fresh[3]+$fresh[4]+$fresh[5]+$fresh[6];
    ?>
<script>
var id = '<?php echo $old; ?>';
   $('#'+id+' '+'#counter').html("<img src='pictures/like.png' width='15px' alt=''><?php if($fresh[1]>0){ ?><img src='pictures/love.png' width='15px' alt=''><?php } if($fresh[2]>0){ ?> <img src='pictures/haha.png' width='15px' alt=''> <?php } if($fresh[3]>0){ ?> <img src='pictures/sad.png' width='15px' alt=''> <?php } if($fresh[4]>0){ ?> <img src='pictures/angry.png' width='15px' alt=''> <?php } if($fresh[5]>0){ ?> <img src='pictures/care.png' width='15px' alt=''> <?php } if($fresh[6]>0){ ?> <img src='pictures/wow.png' width='15px' alt=''> <?php } ?><h6 class='total' style='font-size: 13px;color: #6b6b6b;margin-left: 2px;'><?php if($counter>=1000000000000) echo round(($counter/1000000000000),1).'T';else if($counter>=1000000000) echo round(($counter/1000000000),1).'B';else if($counter>=1000000) echo round(($counter/1000000),1).'M';else if($counter>=1000) echo round(($counter/1000),1).'K';else if($counter<=999 && $counter>0) echo $counter;?></h6>");
</script>
<button onmouseover="LikeOver(<?php echo $old; ?>)" class="like" onclick="Like(<?php echo $old; ?>)">
<i class="far fa-thumbs-up fas gg"></i>
    <br>
    <span>Like</span>
</button>
    <?php
}
if(isset($_POST['sad'])){
    $sad = $_POST['sad'];
    $person = $_POST['person'];
    $select = mysqli_query($db, "SELECT * FROM `react` WHERE status = $sad AND person = $person");
    $row = mysqli_num_rows($select);
    $found = mysqli_fetch_array($select);
    if($row>0){
          $up = mysqli_query($db, "UPDATE `react` SET `liked` = 0, `love` = 0, `sad` = 1, `haha` = 0, `angry` = 0, `care` = 0, `wow` = 0  WHERE status = $sad AND person = $person");
    }else{
      $insert = mysqli_query($db, "INSERT INTO `react`(`status`, `person`, `sad`) VALUES ($sad, $person, 1)");
    }
//react counter 
$sevenUp = mysqli_query($db,"SELECT SUM(liked), SUM(love), SUM(haha), SUM(sad), SUM(angry), SUM(care), SUM(wow) FROM react WHERE status = $sad");
$fresh = mysqli_fetch_array($sevenUp);
$counter = $fresh[0]+$fresh[1]+$fresh[2]+$fresh[3]+$fresh[4]+$fresh[5]+$fresh[6];
    ?>
<script>
var id = '<?php echo $sad; ?>';
   $('#'+id+' '+'#counter').html("<?php if($fresh[0]>0){?><img src='pictures/like.png' width='15px' alt=''><?php } if($fresh[1]>0){?><img src='pictures/love.png' width='15px' alt=''><?php } if($fresh[2]>0){ ?> <img src='pictures/haha.png' width='15px' alt=''> <?php } ?> <img src='pictures/sad.png' width='15px' alt=''> <?php if($fresh[4]>0){ ?> <img src='pictures/angry.png' width='15px' alt=''> <?php } if($fresh[5]>0){ ?> <img src='pictures/care.png' width='15px' alt=''> <?php } if($fresh[6]>0){ ?> <img src='pictures/wow.png' width='15px' alt=''> <?php } ?><h6 class='total' style='font-size: 13px;color: #6b6b6b;margin-left: 2px;'><?php if($counter>=1000000000000) echo round(($counter/1000000000000),1).'T';else if($counter>=1000000000) echo round(($counter/1000000000),1).'B';else if($counter>=1000000) echo round(($counter/1000000),1).'M';else if($counter>=1000) echo round(($counter/1000),1).'K';else if($counter<=999 && $counter>0) echo $counter;?></h6>");
</script>
<button>
<img onmouseover="LikeOver(<?php echo $sad; ?>)" onclick="reactClk(<?php echo $sad; ?>)" src="pictures/sad.png" width="20px" alt="">
    <br>
    <span>Sad</span>
</button>
    <?php
}
if(isset($_POST['wow'])){
    $wow = $_POST['wow'];
    $person = $_POST['person'];
    $select = mysqli_query($db, "SELECT * FROM `react` WHERE status = $wow AND person = $person");
    $row = mysqli_num_rows($select);
    $found = mysqli_fetch_array($select);
    if($row>0){
          $up = mysqli_query($db, "UPDATE `react` SET `liked` = 0, `love` = 0, `sad` = 0, `haha` = 0, `angry` = 0, `care` = 0, `wow` = 1  WHERE status = $wow AND person = $person");
    }else{
      $insert = mysqli_query($db, "INSERT INTO `react`(`status`, `person`, `wow`) VALUES ($wow, $person, 1)");
    }
//react counter 
$sevenUp = mysqli_query($db,"SELECT SUM(liked), SUM(love), SUM(haha), SUM(sad), SUM(angry), SUM(care), SUM(wow) FROM react WHERE status = $wow");
$fresh = mysqli_fetch_array($sevenUp);
$counter = $fresh[0]+$fresh[1]+$fresh[2]+$fresh[3]+$fresh[4]+$fresh[5]+$fresh[6];
    ?>
<script>
var id = '<?php echo $wow; ?>';
   $('#'+id+' '+'#counter').html("<?php if($fresh[0]>0){?><img src='pictures/like.png' width='15px' alt=''><?php  } if($fresh[1]>0){?><img src='pictures/love.png' width='15px' alt=''><?php } if($fresh[2]>0){ ?> <img src='pictures/haha.png' width='15px' alt=''> <?php } if($fresh[3]>0){ ?> <img src='pictures/sad.png' width='15px' alt=''> <?php } if($fresh[4]>0){ ?> <img src='pictures/angry.png' width='15px' alt=''> <?php } if($fresh[5]>0){ ?> <img src='pictures/care.png' width='15px' alt=''> <?php } ?> <img src='pictures/wow.png' width='15px' alt=''><h6 class='total' style='font-size: 13px;color: #6b6b6b;margin-left: 2px;'><?php if($counter>=1000000000000) echo round(($counter/1000000000000),1).'T';else if($counter>=1000000000) echo round(($counter/1000000000),1).'B';else if($counter>=1000000) echo round(($counter/1000000),1).'M';else if($counter>=1000) echo round(($counter/1000),1).'K';else if($counter<=999 && $counter>0) echo $counter;?></h6>");
</script>
<button>
<img onmouseover="LikeOver(<?php echo $wow; ?>)" onclick="reactClk(<?php echo $wow; ?>)" src="pictures/wow.png" width="20px" alt="">
    <br>
    <span>Wow</span>
</button>
    <?php
}
if(isset($_POST['angry'])){
    $angry = $_POST['angry'];
    $person = $_POST['person'];
    $select = mysqli_query($db, "SELECT * FROM `react` WHERE status = $angry AND person = $person");
    $row = mysqli_num_rows($select);
    $found = mysqli_fetch_array($select);
    if($row>0){
          $up = mysqli_query($db, "UPDATE `react` SET `liked` = 0, `love` = 0, `sad` = 0, `haha` = 0, `angry` = 1, `care` = 0, `wow` = 0  WHERE status = $angry AND person = $person");
    }else{
      $insert = mysqli_query($db, "INSERT INTO `react`(`status`, `person`, `angry`) VALUES ($angry, $person, 1)");
    }
//react counter 
$sevenUp = mysqli_query($db,"SELECT SUM(liked), SUM(love), SUM(haha), SUM(sad), SUM(angry), SUM(care), SUM(wow) FROM react WHERE status = $angry");
$fresh = mysqli_fetch_array($sevenUp);
$counter = $fresh[0]+$fresh[1]+$fresh[2]+$fresh[3]+$fresh[4]+$fresh[5]+$fresh[6];
    ?>
<script>
var id = '<?php echo $angry; ?>';
   $('#'+id+' '+'#counter').html("<?php if($fresh[0]>0){?><img src='pictures/like.png' width='15px' alt=''><?php } if($fresh[1]>0){?><img src='pictures/love.png' width='15px' alt=''><?php } if($fresh[2]>0){ ?> <img src='pictures/haha.png' width='15px' alt=''> <?php } if($fresh[3]>0){ ?> <img src='pictures/sad.png' width='15px' alt=''> <?php } ?> <img src='pictures/angry.png' width='15px' alt=''> <?php if($fresh[5]>0){ ?> <img src='pictures/care.png' width='15px' alt=''> <?php } if($fresh[6]>0){ ?> <img src='pictures/wow.png' width='15px' alt=''> <?php } ?><h6 class='total' style='font-size: 13px;color: #6b6b6b;margin-left: 2px;'><?php if($counter>=1000000000000) echo round(($counter/1000000000000),1).'T';else if($counter>=1000000000) echo round(($counter/1000000000),1).'B';else if($counter>=1000000) echo round(($counter/1000000),1).'M';else if($counter>=1000) echo round(($counter/1000),1).'K';else if($counter<=999 && $counter>0) echo $counter;?></h6>");
</script>
<button>
<img onmouseover="LikeOver(<?php echo $angry; ?>)" onclick="reactClk(<?php echo $angry; ?>)" src="pictures/angry.png" width="20px" alt="">
    <br>
    <span>Angry</span>
</button>
    <?php
}
if(isset($_POST['care'])){
    $care = $_POST['care'];
    $person = $_POST['person'];
    $select = mysqli_query($db, "SELECT * FROM `react` WHERE status = $care AND person = $person");
    $row = mysqli_num_rows($select);
    $found = mysqli_fetch_array($select);
    if($row>0){
          $up = mysqli_query($db, "UPDATE `react` SET `liked` = 0, `love` = 0, `sad` = 0, `haha` = 0, `angry` = 0, `care` = 1, `wow` = 0  WHERE status = $care AND person = $person");
    }else{
      $insert = mysqli_query($db, "INSERT INTO `react`(`status`, `person`, `care`) VALUES ($care, $person, 1)");
    }
//react counter 
$sevenUp = mysqli_query($db,"SELECT SUM(liked), SUM(love), SUM(haha), SUM(sad), SUM(angry), SUM(care), SUM(wow) FROM react WHERE status = $care");
$fresh = mysqli_fetch_array($sevenUp);
$counter = $fresh[0]+$fresh[1]+$fresh[2]+$fresh[3]+$fresh[4]+$fresh[5]+$fresh[6];
    ?>
<script>
var id = '<?php echo $care; ?>';
   $('#'+id+' '+'#counter').html("<?php if($fresh[0]>0){?><img src='pictures/like.png' width='15px' alt=''><?php } if($fresh[1]>0){?><img src='pictures/love.png' width='15px' alt=''><?php } if($fresh[2]>0){ ?> <img src='pictures/haha.png' width='15px' alt=''> <?php } if($fresh[3]>0){ ?> <img src='pictures/sad.png' width='15px' alt=''> <?php } if($fresh[4]>0){ ?> <img src='pictures/angry.png' width='15px' alt=''> <?php } ?> <img src='pictures/care.png' width='15px' alt=''> <?php if($fresh[6]>0){ ?> <img src='pictures/wow.png' width='15px' alt=''> <?php } ?><h6 class='total' style='font-size: 13px;color: #6b6b6b;margin-left: 2px;'><?php if($counter>=1000000000000) echo round(($counter/1000000000000),1).'T';else if($counter>=1000000000) echo round(($counter/1000000000),1).'B';else if($counter>=1000000) echo round(($counter/1000000),1).'M';else if($counter>=1000) echo round(($counter/1000),1).'K';else if($counter<=999 && $counter>0) echo $counter;?></h6>");
</script>
<button>
<img onmouseover="LikeOver(<?php echo $care; ?>)" onclick="reactClk(<?php echo $care; ?>)" src="pictures/care.png" width="20px" alt="">
    <br>
    <span>Care</span>
</button>
    <?php
}
if(isset($_POST['liked'])){
  $liked = $_POST['liked'];
  $person = $_POST['person'];  
  $select = mysqli_query($db, "SELECT * FROM `react` WHERE status = $liked AND person = $person");
  $row = mysqli_num_rows($select);
  $found = mysqli_fetch_array($select);
  if($row>0){
    if($found['liked'] == 1){
        $up = mysqli_query($db, "UPDATE `react` SET `liked` = 0, `love` = 0, `sad` = 0, `haha` = 0, `angry` = 0, `care` = 0, `wow` = 0 WHERE status = $liked AND person = $person");
      }else{
        $up = mysqli_query($db, "UPDATE `react` SET `liked` = 1, `love` = 0, `sad` = 0, `haha` = 0, `angry` = 0, `care` = 0, `wow` = 0 WHERE status = $liked AND person = $person");
      }
  }else{
    $insert = mysqli_query($db, "INSERT INTO `react`(`status`, `person`, `liked`) VALUES ($liked, $person, 1)");
  }
  //render like img also count
  $sevenUp = mysqli_query($db,"SELECT SUM(liked), SUM(love), SUM(haha), SUM(sad), SUM(angry), SUM(care), SUM(wow) FROM react WHERE status = $liked");
  $fresh = mysqli_fetch_array($sevenUp);
  $counter = $fresh[0]+$fresh[1]+$fresh[2]+$fresh[3]+$fresh[4]+$fresh[5]+$fresh[6];
  if($found['liked'] == 1){
      if($fresh[0]>0){
        ?>
      <img src="pictures/like.png" width="15px" alt="">
      <?php
      }
      if($fresh[1]>0){
        ?>
        <img src="pictures/love.png" width="15px" alt="">
        <?php
      }
      if($fresh[2]>0){
        ?>
        <img src="pictures/haha.png" width="15px" alt="">
        <?php
      }
      if($fresh[3]>0){
        ?>
        <img src="pictures/sad.png" width="15px" alt="">
        <?php
      }
      if($fresh[4]>0){
        ?>
        <img src="pictures/angry.png" width="15px" alt="">
        <?php
      }
      if($fresh[5]>0){
        ?>
        <img src="pictures/care.png" width="15px" alt="">
        <?php
      }
      if($fresh[6]>0){
        ?>
        <img src="pictures/wow.png" width="15px" alt="">
        <?php
      }
      ?>
<h6 class='total' style='font-size: 13px;color: #6b6b6b;margin-left: 2px;'><?php if($counter>=1000000000000) echo round(($counter/1000000000000),1).'T';else if($counter>=1000000000) echo round(($counter/1000000000),1).'B';else if($counter>=1000000) echo round(($counter/1000000),1).'M';else if($counter>=1000) echo round(($counter/1000),1).'K';else if($counter<=999 && $counter>0) echo $counter;?></h6>
      <?php
    }else{
        ?>
      <img src="pictures/like.png" width="15px" alt="">
      <?php
      if($fresh[1]>0){
        ?>
        <img src="pictures/love.png" width="15px" alt="">
        <?php
      }
      if($fresh[2]>0){
        ?>
        <img src="pictures/haha.png" width="15px" alt="">
        <?php
      }
      if($fresh[3]>0){
        ?>
        <img src="pictures/sad.png" width="15px" alt="">
        <?php
      }
      if($fresh[4]>0){
        ?>
        <img src="pictures/angry.png" width="15px" alt="">
        <?php
      }
      if($fresh[5]>0){
        ?>
        <img src="pictures/care.png" width="15px" alt="">
        <?php
      }
      if($fresh[6]>0){
        ?>
        <img src="pictures/wow.png" width="15px" alt="">
        <?php
      }
      ?>
     <h6 class='total' style='font-size: 13px;color: #6b6b6b;margin-left: 2px;'><?php if($counter>=1000000000000) echo round(($counter/1000000000000),1).'T';else if($counter>=1000000000) echo round(($counter/1000000000),1).'B';else if($counter>=1000000) echo round(($counter/1000000),1).'M';else if($counter>=1000) echo round(($counter/1000),1).'K';else if($counter<=999 && $counter>0) echo $counter;?></h6>
      <?php
      }
  //end
}
if(isset($_POST['hitter'])){
    $hit = $_POST['hitter'];
    $person = $_POST['person'];
    $select = mysqli_query($db, "SELECT * FROM `react` WHERE status = $hit AND person = $person");
    $row = mysqli_num_rows($select);
    $found = mysqli_fetch_array($select);
    if($row>0){
          $up = mysqli_query($db, "UPDATE `react` SET `liked` = 1, `love` = 0, `sad` = 0, `haha` = 0, `angry` = 0, `care` = 0, `wow` = 0  WHERE status = $hit AND person = $person");
    }else{
      $insert = mysqli_query($db, "INSERT INTO `react`(`status`, `person`, `liked`) VALUES ($hit, $person, 1)");
    }
    //react counter 
 $sevenUp = mysqli_query($db,"SELECT SUM(liked), SUM(love), SUM(haha), SUM(sad), SUM(angry), SUM(care), SUM(wow) FROM react WHERE status = $hit");
 $fresh = mysqli_fetch_array($sevenUp);
 $counter = $fresh[0]+$fresh[1]+$fresh[2]+$fresh[3]+$fresh[4]+$fresh[5]+$fresh[6];
     ?>
 <script>
 var id = '<?php echo $hit; ?>';
    $('#'+id+' '+'#counter').html("<img src='pictures/like.png' width='15px' alt=''><?php if($fresh[1]>0){ ?><img src='pictures/love.png' width='15px' alt=''><?php } if($fresh[2]>0){ ?> <img src='pictures/haha.png' width='15px' alt=''> <?php } if($fresh[3]>0){ ?> <img src='pictures/sad.png' width='15px' alt=''> <?php } if($fresh[4]>0){ ?> <img src='pictures/angry.png' width='15px' alt=''> <?php } if($fresh[5]>0){ ?> <img src='pictures/care.png' width='15px' alt=''> <?php } if($fresh[6]>0){ ?> <img src='pictures/wow.png' width='15px' alt=''> <?php } ?><h6 class='total' style='font-size: 13px;color: #6b6b6b;margin-left: 2px;'><?php if($counter>=1000000000000) echo round(($counter/1000000000000),1).'T';else if($counter>=1000000000) echo round(($counter/1000000000),1).'B';else if($counter>=1000000) echo round(($counter/1000000),1).'M';else if($counter>=1000) echo round(($counter/1000),1).'K';else if($counter<=999 && $counter>0) echo $counter;?></h6>");
 </script>
 <button>
<img onmouseover="LikeOver(<?php echo $hit; ?>)" onclick="reactClk(<?php echo $hit; ?>)" src="pictures/like.png" width="20px" alt="">
    <br>
    <span>Like</span>
</button>
 <?php
}
?>