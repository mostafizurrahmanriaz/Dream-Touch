<?php
if($high == 0 || !isset($_COOKIE['token'])){
}else{
if(isset($_GET['wrong'])){
?>
<script>
alert("Please write something");
</script>
<?php
}
?>
<div style="overflow: hidden;">
<div class="status-container">
    <div>
<button class="s-btn">Create Post</button>   
    </div>
    <div></div>
    <div></div>
    <div>
    <button onclick="send()" style="padding: 7px 17px!important;border: none;background: #2196f3;color:white;" class="s-post btn info" type="button">POST</button>
    </div>
</div>
<hr class="h">
<div class="box-container">
    <div>
    <img src="pictures/user.png" class="avatar" alt="avator">
    <span><?php echo $full['name']; ?></span>
    </div>
</div>
<hr class="h">
<form id="myForm" action="social/upload.php" enctype="multipart/form-data" method="POST">
    <div class="color-panel">
    <textarea id="write" name="speech" rows="10" cols="30" placeholder="Share your experience"></textarea>
    </div>
   <br>
   <hr class="h">
   <br>
  <div style="margin-left: 10px;">
  <input type='hidden' name="u_id" value='<?php echo $store; ?>'>
  <input type="color" id="color" value="#ffffff" name="color">
    <label class="upload_i" for="image_uploads"><i style="color: #4caf50;font-size: 39px;" class="fas fa-images"></i></label>
    <input type="file" class="upload_i" id="image_uploads" name="images[]" accept=".jpg, .jpeg, .png">
  </div>
     </form> 
<div class="preview">
  </div>
</div>
  <?php
}
  ?>
<br><br>
<script>
$("#dropzone").click(function() 
{ 
$('.Aa').hide();
$('textarea').css('height', '50px');
 });
 $('#Aa').click(function () {  
$('#dropzone').hide();
 });
 jQuery('.s-post').dblclick(function(e){
  e.preventDefault();
});
document.getElementById("color").addEventListener("change", function (){ 
var bc = $(this).val();
$('.upload_i').hide();
if(bc === '#ffffff'){
    $('.upload_i').show();
}
$('textarea').css({"background": bc});
$('.color-panel').css({"background": bc});
  });
 function send(event) {
   $('.s-post').hide();
     document.getElementById("myForm").submit();
}
//image preview 
const input = document.querySelector('#image_uploads');
    const preview = document.querySelector('.preview');

    input.style.opacity = 0;

    input.addEventListener('change', updateImageDisplay);

    function updateImageDisplay() {
        $('#color').hide()
      while(preview.firstChild) {
        preview.removeChild(preview.firstChild);
      }

      const curFiles = input.files;
      if(curFiles.length === 0) {
        const para = document.createElement('p');
        preview.appendChild(para);
      } else {
        for(const file of curFiles) {
          if(validFileType(file)) {
            const image = document.createElement('img');
            image.src = URL.createObjectURL(file);
            image.setAttribute("class", "prev-image");
            preview.appendChild(image);
          } else {
            para.textContent = `File name ${file.name}: Not a valid file type. Update your selection.`;
            preview.appendChild(para);
          }
        }
      }
    }
    const fileTypes = [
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
      return fileTypes.includes(file.type);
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
</script>