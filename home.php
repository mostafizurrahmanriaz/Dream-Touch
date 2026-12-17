
<div class="status-bar">
  <div style="flex-grow: 1; background: none;"><img src="pictures/user.png" class="avatar" alt=""></div>
  <div id="second_grow" onclick="state()" style="flex-grow: 8;"><span style="font-size: 15px;">Share your experience</span></div>
</div>
<br>
<div id="All_con">
<?php
$specific = $full['user_id'];
$choose = mysqli_query($db, "SELECT * FROM `status` order by id DESC");
while($find = mysqli_fetch_array($choose)){
?>
<div id="<?php echo $find['id']; ?>" style="overflow: hidden;">
<hr style="background-color: #dedede;height: 10px;border: none;">
<div class="post-container">
<span style="font-size: 17px;position: absolute;margin-left: 60px;margin-top: 20px;font-weight: bold;"><?php $talent = mysqli_query($db, "SELECT * FROM `user` WHERE user_id = $find[4]"); while($killer = mysqli_fetch_array($talent)){ echo $killer['name']; } ?></span>
  <div class="post-item"><img src="pictures/user.png" class="avatar" alt="">
  <span style="position: absolute;margin-top: 25px;font-size: 13px;margin-left: 12px;"><?php $time = $find['date']; $diff	 = time() - $time;$sec	 = $diff; $min	 = round($diff / 60 ); $hrs	 = round($diff / 3600); $days	 = round($diff / 86400 );$weeks	 = round($diff / 604800); $mnths	 = round($diff / 2600640 ); $yrs	 = round($diff / 31207680 ); if($sec <= 60) { echo "$sec seconds"; }else if($min <= 60) { if($min==1) { echo "one minute"; } else { echo "$min minutes"; } } else if($hrs <= 24) { if($hrs == 1) { echo "an hour"; } else { echo "$hrs hours"; } } else if($days <= 7) { if($days == 1) { echo "Yesterday"; } else { echo "$days days"; } } else if($weeks <= 4.3) { if($weeks == 1) { echo "a week"; } else { echo "$weeks weeks"; } } else if($mnths <= 12) { if($mnths == 1) { echo "a month"; } else { echo "$mnths months"; } } else { if($yrs == 1) { echo "one year"; } else { echo "$yrs years"; } }  ?></span>
</div>
  <div class="post-item"></div> 
  <div style='text-align: right;margin-top: -12px;' class="post-item"><i style="color: #b7b7b7" class="fas fa-ellipsis-h"></i></div> 
</div>
<div style="background: white;font-size: 15px;margin-top: -7px;">
  <?php
  if($find['speech']!= null){
  // strip tags to avoid breaking any html
$string = strip_tags($find['speech']);
if (strlen($string) > 500) {

    // truncate string
    $stringCut = substr($string, 0, 500);
    $endPoint = strrpos($stringCut, ' ');

    //if the string doesn't contain any space then it will cut without word basis.
    $string = $endPoint? substr($stringCut, 0, $endPoint) : substr($stringCut, 0);
    $string .= "... <a onclick=fullTxt($find[id])><b>See More</b></a>";
}
echo "<div style='margin-left: 7px;margin-bottom: 12px;' id='text'>$string</div>";
  }
if($find['image'] != ''){
  $images = $find['image'] ? $find['image']: '';
  $retry = explode(" ", $images);
  $arr_count = count($retry);
  if($arr_count  === 1){
?>
<img onclick="showImg(<?php echo $find['id']; ?>, '<?php echo $retry[0]; ?>')" style='object-fit: cover;width: 100%;' src="pictures/status/<?php echo $retry[0]; ?>">
<?php  
  }else{
  for($i = 0; $i<$arr_count; $i++){
?>
<div style='width: 50%; float: left;'><img onclick="showImg(<?php echo $find['id']; ?>, '<?php echo $retry[0]; ?>')" style='object-fit: cover;width: 100%;height:200px' src="pictures/status/<?php echo $retry[$i]; ?>"></div>
<?php
  if($arr_count>4 && $i === 2){
    break;
  }
  if($arr_count==3 && $i === 1){
    break;
  }
}
if($arr_count == 3){
  ?>
  <img onclick="showImg(<?php echo $find['id']; ?>, '<?php echo $retry[2]; ?>')" style='object-fit: cover;width: 100%;height:200px' src="pictures/status/<?php echo $retry[2]; ?>">
  <?php
}
  if($arr_count>4){
  ?>
<div class="image-container" style="position: relative;width: 50%;float: left;margin-bottom: 10px;">
<img onclick="showImg(<?php echo $find['id']; ?>, '<?php echo $retry[3]; ?>')" style='object-fit: cover;width: 100%;height:200px' src="pictures/status/<?php echo $retry[3]; ?>">
<div style="position: absolute;top: 50%;left: 50%;transform: translate(-50%, -50%);font-size: 25px;">4+</div>
</div>
<?php
}
}
}
  ?>
</div>
<div style="display: inline-flex;margin-top: 13px;margin-left: 8px;" id="counter">
<?php 
//react count
$sevenUp = mysqli_query($db,"SELECT SUM(liked), SUM(love), SUM(haha), SUM(sad), SUM(angry), SUM(care), SUM(wow) FROM react WHERE status = $find[id]");
$fresh = mysqli_fetch_array($sevenUp);
$counter = $fresh[0]+$fresh[1]+$fresh[2]+$fresh[3]+$fresh[4]+$fresh[5]+$fresh[6];
if($counter>0){
  ?>
<?php if($fresh[0]>0){ ?>
<img src="pictures/like.png" width="15px" alt="">
<?php } if($fresh[1]>0){ ?>
<img src="pictures/love.png" width="15px" alt="">
<?php } if($fresh[2]>0){ ?>
<img src="pictures/haha.png" width="15px" alt="">
<?php } if($fresh[3]>0){ ?>
<img src="pictures/sad.png" width="15px" alt="">
<?php } if($fresh[4]>0){ ?>
<img src="pictures/angry.png" width="15px" alt="">
<?php } if($fresh[5]>0){ ?>
<img src="pictures/care.png" width="15px" alt="">
<?php } if($fresh[6]>0){ ?>
<img src="pictures/wow.png" width="15px" alt="">
<?php } ?>
<h6 class='total' style="font-size: 13px;color: #6b6b6b;margin-left: 2px;"><?php 
if($counter>=1000000000000) echo round(($counter/1000000000000),1).'T';
else if($counter>=1000000000) echo round(($counter/1000000000),1).'B';
else if($counter>=1000000) echo round(($counter/1000000),1).'M';
else if($counter>=1000) echo round(($counter/1000),1).'K';
else if($counter<=999) echo $counter;
?></h6>
<?php
}
?>
</div>
<hr style="margin: 7px; margin-top: 15px;" class='h'>
<div class="post-container">
<!--emoji-->
<div style="display: none;position:absolute;" id='emoji' onmouseleave="Likeout(<?php echo $find['id']; ?>)">
<img id="likee" onclick="React('like', <?php echo $find['id']; ?>)" src="pictures/like.png" width="13%" alt="">
<img id="old" style="display: none;" onclick="React('old', <?php echo $find['id']; ?>)" src="pictures/like.png" width="13%" alt="">
<img onclick="React('love', <?php echo $find['id']; ?>)" src="pictures/06.gif" width="13%" alt="">
<img onclick="React('haha', <?php echo $find['id']; ?>)" src="pictures/11.gif" width="13%" alt="">
<img onclick="React('sad', <?php echo $find['id']; ?>)" src="pictures/13.gif" width="13%" alt="">
<img onclick="React('angry', <?php echo $find['id']; ?>)" src="pictures/02.gif" width="13%" alt="">
<img onclick="React('wow', <?php echo $find['id']; ?>)" src="pictures/10.gif" width="13%" alt="">
<img onclick="React('care', <?php echo $find['id']; ?>)" src="pictures/09.gif" width="13%" alt="">
</div>
  <div class="post-item2 <?php echo $find['id']; ?>">
  <?php
  error_reporting(0);
  $solid = mysqli_query($db,"SELECT * FROM react WHERE person = $holder AND status = $find[id]");
  $pick = mysqli_fetch_array($solid);
  $saw = $pick[3]+$pick[4]+$pick[5]+$pick[6]+$pick[7]+$pick[8]+$pick[9];
  if($saw>0){
    if($pick['liked'] == 1){
    ?>
       <button onmouseover="LikeOver(<?php echo $find['id']; ?>)" onclick="Like(<?php echo $find['id']; ?>)"> <i class="far fa-thumbs-up fas gg"></i>
<br>
    <span>Like</span>
    </button>
    <?php
  }elseif($pick['love'] == 1){
    ?>
    <button>
<img onmouseover="LikeOver(<?php echo $find['id']; ?>)" onclick="reactClk(<?php echo $find['id']; ?>)" src="pictures/love.png" width="20px" alt="">
    <br>
    <span>Love</span>
</button>
    <?php
  }elseif($pick['haha'] == 1){
    ?>
    <button>
    <img onmouseover="LikeOver(<?php echo $find['id']; ?>)" onclick="reactClk(<?php echo $find['id']; ?>)" src="pictures/haha.png" width="20px" alt="">
        <br>
        <span>Haha</span>
    </button>
        <?php
  }elseif($pick['sad'] == 1){
    ?>
    <button>
    <img onmouseover="LikeOver(<?php echo $find['id']; ?>)" onclick="reactClk(<?php echo $find['id']; ?>)" src="pictures/sad.png" width="20px" alt="">
        <br>
        <span>Sad</span>
    </button>
        <?php
  }elseif($pick['wow'] == 1){
    ?>
    <button>
    <img onmouseover="LikeOver(<?php echo $find['id']; ?>)" onclick="reactClk(<?php echo $find['id']; ?>)" src="pictures/wow.png" width="20px" alt="">
        <br>
        <span>Wow</span>
    </button>
        <?php
  }elseif($pick['angry'] == 1){
    ?>
    <button>
    <img onmouseover="LikeOver(<?php echo $find['id']; ?>)" onclick="reactClk(<?php echo $find['id']; ?>)" src="pictures/angry.png" width="20px" alt="">
        <br>
        <span>Angry</span>
    </button>
        <?php
  }elseif($pick['care'] == 1){
    ?>
    <button>
    <img onmouseover="LikeOver(<?php echo $find['id']; ?>)" onclick="reactClk(<?php echo $find['id']; ?>)" src="pictures/care.png" width="20px" alt="">
        <br>
        <span>Care</span>
    </button>
        <?php
  }
}else{
  ?>
       <button onmouseover="LikeOver(<?php echo $find['id']; ?>)" onclick="Like(<?php echo $find['id']; ?>)"> <i class="far fa-thumbs-up"></i>
<br>
    <span>Like</span>
    </button>
  <?php
}
  ?>
</div>
  <div  class="post-item2">
  <button onclick="comment(<?php echo $find['id']; ?>)">
  <i class="far fa-comment-alt"></i>
  <br>
    <span>Comment</span>
  </button>
</div>
  <div  class="post-item2">
<button>
<i class="far fa-share-square"></i>
<br>
  <span>Share</span>
</button>
  </div>
</div>
</div>
<?php }  
?>
</div>
<script>
function fullTxt(id) {
  $.post("social/ajax.php", {
divId: id
  }, function (data, success) {
$("#"+id+' '+"#text").text(data);
    });
}
function showImg(id, img) {
  $.post("social/ajax.php", {
u__id: id,
Img: img
  }, function (data, success) {
    $(".tab").hide();
    $("marquee").hide();
$('#All_con').hide();
$(".status-bar").after(data);
    });
}
</script>
  <script>
    function state() {   
      window.location.href = 'index.php?status=active';  
    }
   function bye() {
    $(".tab").show();
    $("#bye").hide();
    $('#All_con').show();
    $("#cutDown").hide();
    $('marquee').show();
     }
//like
function Like(id) {
  $("#"+id+' '+'#emoji').hide();
  $("."+id+' '+'i').toggleClass("fas gg");
  $('body').after('<audio controls autoplay style="display:none;"><source src="ringtone/like.mp3" type="audio/ogg"></audio>');
 
  $.post("social/ajax.php", {
liked: id,
person: '<?php echo $full['user_id']; ?>'
  }, function (data) {
   $('#'+id+' '+'#counter').html(data); 
  });
}
function LikeOver(id) {  
  $("#"+id+' '+'#emoji').show();
}
function Likeout(id) {  
  $("#"+id+' '+'#emoji').hide();
}
function React(react, id) {
  if(react != 'like'){
    $("#"+id+' '+'#emoji'+' '+'#old').show();
    $("#"+id+' '+'#emoji'+' '+'#likee').hide();
  }
if(react === 'like'){
  $("."+id+' '+'i').addClass('fas gg');
  $.post("social/ajax.php", {
hitter: id,
person: '<?php echo $full['user_id']; ?>'
  }, function (data) {
$("."+id).html(data);
    });
}else if(react === 'love'){

  $.post("social/ajax.php", {
r: id,
person: '<?php echo $full['user_id']; ?>'
  }, function (data) {
$("."+id).html(data);
    });
}else if(react === 'haha'){
  $.post("social/ajax.php", {
haha: id,
person: '<?php echo $full['user_id']; ?>'
  }, function (data) {
$("."+id).html(data);
    });
}else if(react === 'old'){
  $.post("social/ajax.php", {
old: id,
person: '<?php echo $full['user_id']; ?>'
  }, function (data) {
$("."+id).html(data);
    });
}else if(react === 'sad'){
  $.post("social/ajax.php", {
sad: id,
person: '<?php echo $full['user_id']; ?>'
  }, function (data) {
$("."+id).html(data);
    });
}else if(react === 'wow'){
  $.post("social/ajax.php", {
wow: id,
person: '<?php echo $full['user_id']; ?>'
  }, function (data) {
$("."+id).html(data);
    });
}else if(react === 'angry'){
  $.post("social/ajax.php", {
angry: id,
person: '<?php echo $full['user_id']; ?>'
  }, function (data) {
$("."+id).html(data);
    });
}else if(react === 'care'){
  $.post("social/ajax.php", {
care: id,
person: '<?php echo $full['user_id']; ?>'
  }, function (data) {
$("."+id).html(data);
    });
}
  $("#"+id+' '+'#emoji').hide();
  }

function reactClk(id) { 
  $("#"+id+' '+'#emoji').hide();
  $.post("social/ajax.php", {
u_react: id,
person: '<?php echo $full['user_id']; ?>'
  }, function (data) {
    $("."+id).html(data);
    });
 }
</script>
<script> 
function comment(id) { 
  $.post("social/comment.php", {
comment: id,
person: '<?php echo $holder; ?>',
owner_id: '<?php echo $store; ?>'
  }, function (data) {
    $("#Home").after(data);
    });
 }
 //back btn click 
 function back() {
   $("#comment_box").hide();
 }
function img_close() {
  $(".image-prev").hide();
  $(".img-times").hide();
  $("#stk").show();
   $("#emote").show()
   $("#image_show").val("");
     //check
     var check1 = $("#comment-text").val();
var check2 = document.getElementById("sticker_img");
var check3 = document.getElementById("image_show"); 
if(check1.length>0 || check2!=null || check3.files.length>0){
  $(".submit-form").show();  
}else{
  $(".submit-form").hide();  
}
  //
}
function open_stk() {
  $(".sticker").toggle();
  $(".emoji_type").hide();
  $("#emote").removeClass("enable");
   var element = document.getElementById("stk");
   element.classList.toggle("enable");
}

//sticker clicked 
function click_sticker(data) { 
  $(".sticker").hide();
  $(".photo-icon").hide();
  $(".submit-form").show(); 
  const preview = document.querySelector('.prev');
  preview.innerHTML = '';
  const image = document.createElement("img");
  image.src = data;
  image.setAttribute("width", "100px");
  image.setAttribute("id", "sticker_img");
  preview.appendChild(image);
  const times = document.createElement("i");
  times.setAttribute("class", "far fa-times-circle img-times");
  times.setAttribute("onclick", "sticker_close()");
  preview.appendChild(times);
  const input = document.createElement("input");
  input.setAttribute("type", "hidden");
  input.setAttribute("value", data);
  input.setAttribute("name", "sticker");
  preview.appendChild(input);
 }
 //sticker close 
 function sticker_close() { 
  $(".prev").html('');
  $("#emote").show();
  $(".photo-icon").show();
  $("#stk").removeClass("enable");
       //check
var check1 = $("#comment-text").val();
var check2 = document.getElementById("sticker_img");
var check3 = document.getElementById("image_show"); 
if(check1.length>0 || check2!=null || check3.files.length>0){
  $(".submit-form").show();  
}else{
  $(".submit-form").hide();  
}
  //
  }
function c_text_c(){
  var check1 = $("#comment-text").val();
var check2 = document.getElementById("sticker_img");
var check3 = document.getElementById("image_show");
       //check
       if(check1.length>0 || check2!=null || check3.files.length>0){
  $(".submit-form").show();  
}else{
  $(".submit-form").hide();  
}
  //
}
</script>