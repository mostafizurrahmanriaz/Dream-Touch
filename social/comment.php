<?php
require("../db.php");
error_reporting(0);
if(isset($_POST['comment'])){
  $comment = $_POST['comment'];
  $id = $_POST['person'];
  $owner_id = $_POST['owner_id'];
  ?>
<!--comment box -->
<div id="comment_box">
	<div id="commnet_container">
<a href="#<?php echo $comment; ?>" onclick="back()"><button class="return"><i style="color: #424344;" class="fas fa-times"></i></button></a>
<div class="contain-user-comment">
<?php 
  //select comment
  $fetch = mysqli_query($db, "SELECT * FROM comment WHERE status_no = $comment order by id DESC");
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
<!--end comment-->
<!--input comment-->
  <div class='input-comment'>
  <hr class='h'>
  <div>
  <input type="hidden" value="<?php echo $id; ?>" name="id">
  <div class="prev"></div>
 <label for="image_show" class="photo-icon"><i class="fas fa-camera c-icon"></i></label>
  <input id="image_show" type="file" hidden>
  <span id="stk" onclick="open_stk()"><i class="far fa-flushed c-icon t-icon"></i></span>
<button onclick="commented()" class="submit-form" style="float: right;margin-right:8px;display: none;"><i style="color: dodgerblue;font-size: 20px;padding: 10px;" class="fas fa-arrow-right"></i></button>
 </div>
  <textarea onkeyup="c_text_c()" id="comment-text" name="text"></textarea>
  <br><br>
  </div>
  <!--end comment bottom-->
      <!--sticker-->
<div class="sticker" style="display: none;">
<div class="sticker-container">
<img src="pictures/sticker/1.png" width="70px" onclick="click_sticker(this.src)" alt="Love">
<img src="pictures/sticker/2.png" width="70px" onclick="click_sticker(this.src)" alt="Couple">
<img src="pictures/sticker/3.png" width="70px" onclick="click_sticker(this.src)" alt="Crazy">
<img src="pictures/sticker/4.png" width="70px" onclick="click_sticker(this.src)" alt="Haha">
<img src="pictures/sticker/5.png" width="70px" onclick="click_sticker(this.src)" alt="Unfortunate">
<img src="pictures/sticker/6.png" width="70px" onclick="click_sticker(this.src)" alt="Comportable">
<img src="pictures/sticker/7.png" width="70px" onclick="click_sticker(this.src)" alt="Emoji">
<img src="pictures/sticker/8.png" width="70px" onclick="click_sticker(this.src)" alt="Bye Bye">
<img src="pictures/sticker/9.png" width="70px" onclick="click_sticker(this.src)" alt="Sleeping">
</div>
</div>
  <!--end sticker-->
  </div>
  <br>
</div>
<!--end-->
  <?php
}
?>
<script>
//image preview 
var op_img = document.querySelector('#image_show');
    var preview = document.querySelector('.prev');

    op_img.style.width = 0;

    op_img.addEventListener('change', updateImageDisplay);

    function updateImageDisplay() {
      $("#stk").hide();
      $("#emote").hide();
      $(".sticker").hide();
      $(".emoji_type").hide();
      $(".image-prev").show();
      $(".img-times").show();
      $(".submit-form").show();  
      while(preview.firstChild) {
        preview.removeChild(preview.firstChild);
      }

      const curFiles = op_img.files;
      if(curFiles.length === 0) {
        const para = document.createElement('i');
        preview.appendChild(para);
      } else {
        for(const file of curFiles) {
          if(validFileType(file)) {
            const image = document.createElement('img');
            image.src = URL.createObjectURL(file);
            image.setAttribute("class", "image-prev");
            preview.appendChild(image);
            const times = document.createElement("i");
            times.setAttribute("class", "far fa-times-circle img-times");
            times.setAttribute("onclick", "img_close()");
            preview.appendChild(times);
          } else {
            para.textContent = `File name ${file.name}: Not a valid file type. Update your selection.`;
            preview.appendChild(para);
          }
        }
      }
    }
    var file_style = [
        'image/apng',
        'image/bmp',
        'image/gif',
        'image/jpeg',
        'image/pjpeg',
        'image/png',
        'image/svg+xml',
        'image/tiff',
        'image/webp',
        `image/x-icon`
    ];

    function validFileType(file) {
      return file_style.includes(file.type);
    }

    function returnFileSize(number) {
      if(number < 1024) {
        return number + 'bytes';
      } else if(number > 1024 && number < 1048576) {
        return (number/1024).toFixed(1) + 'KB';
      } else if(number > 1048576) {
        return (number/1048576).toFixed(1) + 'MB';
      }
    }
    //commented
    function commented(){
    var x = document.getElementById("image_show");
    var file = (x.files.length >0) ?  x.files[0].name : '';
    var y = document.getElementById("sticker_img");
    var stk = (y!=null) ?  y.src : '';
    var text = document.getElementById("comment-text").value;
    if(x.files.length>0 || text !='' || y!=null){
      $.post("social/commented.php", {
user : '<?php echo $id ?>',
image : file,
sticker : stk,
comment : text,
status_no : '<?php echo $comment; ?>',
  }, function (data, success) {
  $(".contain-user-comment").html(data);
    });
if(x.files.length>0){
    //ajax file upload
var formData = new FormData();
var file_up = $("#image_show")[0].files[0];
formData.append("image", file_up);
$.ajax({
    type:'POST',
    url: "social/uploader.php",
    data:formData,
    cache:false,
    contentType: false,
    processData: false,
    success: function(data){
        // console.log(data);
    }
});
}
//end inserting
//hide show data & all will be default
$(".submit-form").hide();
$(".prev").html('');
$(".photo-icon").show();
$("#stk").show();
$("#stk").removeClass("enable");
$("#image_show").val("");
$("#comment-text").val("");
//at last xml request
var xhr = new XMLHttpRequest();
xhr.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
window.location.href =  'index.php?id=<?php echo $owner_id; ?>'+'#'+this.responseText;
    }
  };
xhr.open("GET", "social/commented.php?response=<?php echo $comment; ?>");
xhr.send();
    }else{
alert("Nothing to do");
    }
  }
//comment like management
function c_like(id){
  $("."+id).toggleClass("c-react");
  $.post("social/ajax2.php", {
comment_react: id,
person: '<?php echo $id; ?>'
  }, function (data) {
   $('#'+id+' '+'.comment-react-counter').html(data); 
  });
}
</script>
