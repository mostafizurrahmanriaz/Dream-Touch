<?php
require('../db.php');
error_reporting(0);
if(isset($_POST['user'])){
    $holder = $_POST['user'];
    $select = mysqli_query($db,"SELECT * FROM user WHERE user_id = $holder");
    $find = mysqli_fetch_array($select);

    $info = mysqli_query($db,"SELECT * FROM info WHERE user = $holder");
    $fetch = mysqli_fetch_array($info);
?>
<button onclick="initial('pro_s')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Back to menu</span></button>
<div class="main-profile-container">
<div style="text-align: center;"><img src="pictures/user.png" width="200px" class="my-profile" alt="myProfile">
<br>
<span><b><?php echo $find['name']; ?></b></span>
</div>
<div class="profile-details">
<div>Login Info</div>
<div style="float: right;margin: -25px 0px;" onclick="edit('profile')"><button style="border: 1px solid dodgerblue;padding: 10px;background: white;">Edit</button></div>
<br>
<hr class="h">
<br>
<div class="p-d">Full Name: <b><?php echo $find['name']; ?></b></div>
<br>
<div  class="p-d">Phone Number: <b><?php echo $find['phone']; ?></b></div>
<br>
<div  class="p-d">Email: <b><?php echo $find['email']; ?></b></div>
<br>
<div  class="p-d">Reffer ID: <b><?php echo $find['user_id']; ?></b></div>
<br>
<div  class="p-d">Account Status: <b><?php echo $find['status']; ?></b></div>
<br><br><br>
<div style="margin-bottom: 5px;">About me</div>
<hr class="h">
<br>
<div  class="p-d">Lives In: <b><?php echo $fetch['address']; ?></b></div>
<br>
<div  class="p-d">Work: <b><?php echo $fetch['work']; ?></b></div>
<br>
<div  class="p-d">Birthday: <b><?php echo $fetch['birthday']; ?></b></div>
<br><br>
<div style="margin-bottom: 5px;">Bio</div>
<hr class="h">
<span><?php echo $fetch['bio']; ?></span>
</div>
</div>
<?php
}
?>