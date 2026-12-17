<?php
$selection = "SELECT * FROM vendor WHERE id='$holder' && status = 'Success'";
$act = mysqli_query($db, $selection);
$power = mysqli_fetch_array($act);
?>
<button onclick="initial('vendor_home')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Vendor Shop</span></button>
<br>
<button class="btn info plain">Customer</button>                  
<div class="home-flex">
<div onclick="sub('search')">
<img src="pictures/vendor/icon/search.svg" alt="icon">
<br>
<span>Search</span>
</div>
<div onclick="sub('user_history')">
<img src="pictures/history.svg" alt="icon">
<br>
<span>History</span>
</div>
<div onclick="sub('vendor_report')">
<img src="pictures/report.svg" alt="icon">
<br>
<span>Report</span>
</div>
<div style="box-shadow: none;">
</div>
<div onclick="sub('status')">
<img src="pictures/vendor/icon/state.svg" alt="icon">
<br>
<span>Status</span>
</div>
</div>
<br>
<?php
if(mysqli_num_rows($act)>0){
?>
<button class="btn info plain">Vendor</button>
<?php 
if($power['status'] == 'Success'){
?>
<div class="home-flex">
<div>
<img src="pictures/vendor/icon/dashboard.svg" alt="icon">
<br>
<span>Dashboard</span>
</div>
<div onclick="sub('pending')">
<img src="pictures/vendor/icon/pending.svg" alt="icon">
<br>
<span>Pending Request</span>
</div>
<div onclick="sub('vendor_history')">
<img src="pictures/vendor/icon/history.svg" alt="icon">
<br>
<span>History</span>
</div>
</div>
<?php
}else{
?>
<div style="text-align: center;"><span>Your request has been proccessing...</span></div>
<?php
}
?>
<?php
}else{
?>
<div><a href="vendor/signUp.php"><button class="noneBtn">Create a Vendor Account</button></a></div>
<?php
}
?>
<!--sub service-->
<div style="display: none;" class="sub-service" id="vendor_request_container">
<div style="display: none;" class="user-request">
<div class="pop-up-ur" style="display: none;">
<div style="margin: 52% auto;" class="pop-up-container">
<h2 class="pop-up-response"></h2>
<br>
<button id="crazyAlert" style="border: none;outline:none;background:none;color:dodgerblue;" class="pop-up-span" onclick="popUp_close()">OK</button>
</div>
</div>
<div class="user-request-handle">
</div></div>
<div class="sub-service-container">
<button onclick="initial('vendor')" style="margin: 0px 6px;width: 97%;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Vendor Shop</span></button>
<select style="width: 47%;float:left;margin: 10px 6px;" name="district" onchange="v_district(this)" id="district">
<?php
 $district = ["Choose district","Barisal","Bhola","Patuakhali","Pirojpur","Bandarban","Brahmanbaria","Chandpur", "Chittagong", "Comilla", "Cox's Bazar","Khagrachhari","Feni","Lakshmipur","Noakhali","Rangamati ","Dhaka", "Faridpur", "Comilla", "Gazipur", "Gopalganj", "Kishoreganj", "Madaripur", "Narayanganj", "Tangai", "Bagerhat", "Jessore", "Khulna", "Satkhira", "Mymensingh", "Bogra", "Pabna", "Dinajpur", "Rangpur", "Sylhet"];
 $count = count($district);
 for($i = 0; $i<$count; $i++){
?>
<option><?php echo $district[$i]; ?></option>
<?php
 }
?>
 </select>
 <?php include "search.php"; ?>
 <div class="v-shop-d-container">
 <?php
  $win = mysqli_query($db, "SELECT * FROM vendor WHERE status = 'Success'");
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
} ?>
 </div>
</div>
</div>
<!--children service-->
<div style="display: none;" class="children-service">
<div style="display: none;" class="pop-up-page"><div class="pop-up-page-container"></div></div>
<div style="display: none;" class="load_time">
<div class="load-container"><div class="LazyLoader"></div></div>
</div>
<div class="pop-up-camp" style="display:none;">
<div style="margin: 52% auto;" class="pop-up-container">
<h2 class="pop-up-response"></h2>
<br>
<button id="crazyAlert" style="border: none;outline:none;background:none;color:dodgerblue;" class="pop-up-span" onclick="popUp_close()">OK</button>
</div>
</div>
<div class="children-container"></div>
</div>