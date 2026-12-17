<?php
require("../db.php");
if(isset($_POST['vData'])){
    $holder = $_POST['vData'];
    include "home.php";
    }
if(isset($_POST['district'])){
    $district = mysqli_real_escape_string($db,$_POST['district']);
    $upazila = mysqli_real_escape_string($db,$_POST['upazila']);
    $win = mysqli_query($db, "SELECT * FROM vendor WHERE district = '$district' && upazila = '$upazila' && status = 'Success'");
if(mysqli_num_rows($win)>0){
while($aimbot = mysqli_fetch_array($win)){
?>
<div class="Viewer">
<div class="v-shop-c">
<div class="v-shop-d"><b>Shop Name:</b> <?php echo $aimbot['shop_name']; ?></div>
<div class="v-shop-d"><b>Shop Address:</b> <?php echo $aimbot['shop_addr']; ?></div>
<div class="v-shop-d"><b>Shop Category:</b> <?php echo $aimbot['shop_category']; ?></div>
<div class="v-shop-d"><b>Discount:</b> <?php echo $aimbot['discount']; ?>%</div>
<button class="btn info" onclick="userRequest(<?php echo $aimbot['id']; ?>, '<?php echo $aimbot['shop_name']; ?>')" style="width: 100%;padding: 6px 26px;background: dodgerblue;color: white;">Get Discount</button>
</div>
</div>
<?php
}
}else{
?>
<span style="text-align: center;">Not found</span>
<?php
}
}
if(isset($_POST['Request'])){
?>
<button onclick="initial('user_request')" style="margin-bottom: 20px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Vendor Shop</span></button>
<div class="v-shop-request">
<span>Shop: <?php echo $_POST['shop']; ?></span><br>
<form id="crazyForm">
<label for="CrazyInput">Amount</label>
<input type="number" class="CrazyInput" onchange="v_user_request(this)">
</form>
<button id="Subbtn" onclick="v_u_r_s(<?php echo $_POST['Request']; ?>)" class="btn info" style="width: 100%;padding: 6px 9px;">Submit</button>
</div>
<?php
}
if(isset($_POST['amount'])){
$amount = mysqli_real_escape_string($db,$_POST['amount']);
$vendor = mysqli_real_escape_string($db,$_POST['Vendor']);
$customer = mysqli_real_escape_string($db,$_POST['Customer']);
$selection = "SELECT * FROM user WHERE user_id=$customer";
$act = mysqli_query($db, $selection);
$holding = mysqli_fetch_array($act);
$name = $holding['name'];
$phone = $holding['phone'];;
  $insert = "INSERT INTO user_request (name, number, amount, vendor, user_id) VALUES ('$name', $phone, $amount, $vendor, $customer)";
  $action = mysqli_query($db, $insert) or die('Not successful insert');
  if($action == true){
    echo 'success';
    exit();
  } 
}
?>