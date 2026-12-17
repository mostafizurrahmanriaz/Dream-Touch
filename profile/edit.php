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
<button onclick="initial('edit_p')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Profile Setting</span></button>
<div style="width: 80%;float:left;">Edit your profile</div>
<div style="width: 20%;float:right;" onclick="edit('save', this)"><button style="padding: 4px 20px;background: white;border: 1px solid dodgerblue;outline: none;">Save</button></div>
<br>
<br>
<form id="EditForm">
<label for="name">Name</label>
<input type="text" id="name" value="<?php echo $find['name']; ?>">
<label for="phone_number">Phone Number</label>
<input type="number" id="phone_number" value="<?php echo $find['phone']; ?>" readonly>
<label for="email">Email</label>
<input type="email" id="email" value="<?php echo $find['email']; ?>">
<label for="addr">Address</label>
<input type="text" id="addr" value="<?php echo $fetch['address']; ?>">
<label for="work">Work</label>
<input type="text" id="work" value="<?php echo $fetch['work']; ?>">
<label for="birth">Birthday</label>
<input type="date" id="birth">
<label for="bio">Bio</label>
<textarea id="bio" cols="20" rows="10"><?php echo $fetch['bio']; ?></textarea>
</form>
<?php
}
?>