<div class="tab">
  <button class="tablinks sub" onclick="openPage(event, 'Home')" id="defaultOpen"><i class='fas fa-home'></i></button>
  <button class="tablinks m" onclick="openPage(event, 'Service')"><i class="fas fa-tachometer-alt"></i></button>
  <button class="tablinks" onclick="openPage(event, 'Tokyo')"><i class='fas fa-users'></i></button>
  <button class="tablinks" onclick="openPage(event, 'Paris')"><i class='fas fa-coins'></i></button>
  <button class="tablinks" onclick="openPage(event, 'Any')"><i class='fas fa-bell'></i></button>
  <button class="tablinks" onclick="openPage(event, 'Menu')"><i class='fas fa-bars'></i></button>
</div>
<marquee style="background-color: white;" behavior="" direction="left">Dream Touch added news feed and updated some features. Now, online shop stopped for maintainence & some features coming soon.</marquee>
<hr class="h">
<div style="padding: 6px 0px; background: white;" id="Home" style="background-color: white;" class="tabcontent">
  <?php 
if($high == 0 || !isset($_COOKIE['token'])){
?>
<script>
  $('.m').attr('id', 'defaultOpen')
  $('.tablinks').css("width", "20%");
$('.sub').remove();
</script>
<?php
}else{
  include "home.php";
}
  ?>
</div>
<div id="Service" class="tabcontent">
  <h3>Services</h3>
<?php include "Divided/service.php"; ?>
<div id="service-div" class="service-div">
<div class="service-container-div"></div></div>
</div>
<div id="Paris" class="tabcontent">
<?php include "balance.php"; ?>
</div>
<div id="Tokyo" class="tabcontent">
<?php include "user.php" ?>
</div>
<div id="Any" class="tabcontent">
<?php include "test.php"; ?>
</div>
<div id="Menu" class="tabcontent">
<?php
if($high == 0 || !isset($_COOKIE['token'])){
?>
<script>
  $('body').css("background", "white");
</script>
<div style="text-align: center;">
<a href="reg/signIn.php"><button style="padding: 14px 50px;margin: 3px;" class='btn info'>Login</button></a>
<a href="reg/secure_register.php"><button style="padding: 14px 50px;margin: 3px;"  class='btn info'>Register</button></a>
</div>
<?php
}else{
?>
<h3>Menu</h3>
<br>
<!--flex-->
<div class="flex-container profile">
  <div>
  <img onclick="menu('profile')" id="pic" src="pictures/user.png" alt="Avatar">
<span  onclick="menu('profile')"><?php echo $full['name']; ?></span>
<hr class="h" style="margin: 9px;">
<div class="profile-bottom">
<button class="noneBtn" style="color: black;border:none;">Reffer ID: <b style="color: dodgerblue;"><?php echo $full['user_id']; ?></b></button>

<?php
if($full['status'] == 'Basic'){
?>
<button onclick="upgrade()" class="Upgrade">Upgrade Account</button>
<?php
}elseif($full['status'] == 'Premium'){
?>
<button class="Upgrade" style="color: #009688;">PREMIUM</button>
<?php
}
?>
</div>
  </div>
</div>
<br>
<!--Grid-->
<div class="grid-container">
<div onclick="menu('p_history')">
  <img src="pictures/history.svg" alt="Avatar" class="avatar">
<br>
<span>Premium History</span>
  </div>
  <div onclick="generation('report')">
  <img src="pictures/report.svg" alt="Avatar" class="avatar">
<br>
<span>Generation Report</span>
  </div>
  <div onclick="menu('p_report')">
  <img src="pictures/report2.svg" alt="Avatar" class="avatar">
<br>
<span>Premium Report</span>
  </div>
  <div onclick="menu('transfer')">
  <img src="pictures/transfer.svg" alt="Avatar" class="avatar">
<br>
<span>Banalance Transfer</span>
  </div>
  <div onclick="menu('withdraw')">
  <img src="pictures/withdrawal.svg" alt="Avatar" class="avatar">
<br>
<span>Withdraw</span>
  </div>
  <div onclick="menu('deposit')">
  <img src="pictures/deposit.svg" alt="Avatar" class="avatar">
<br>
<span>Deposit</span>
  </div>
  <div>
  <img src="pictures/report.svg" alt="Avatar" class="avatar">
<br>
<span>Videos On Watch</span>
  </div>
  <div>
  <img src="pictures/fundraiser.svg" alt="Avatar" class="avatar">
<br>
<span>Fundraisers</span>
  </div>
</div>
<br>
<!--other-->
<div class="other-service">
<div onclick="menu('help')">
  <img src="pictures/help.svg" alt="Avatar" id="other" class="avatar">
<span>Help & Support</span>
</div>
<div onclick="menu('setting')">
  <img src="pictures/settings.svg" alt="Avatar" id="other" class="avatar">
<span>Settings</span>
</div>
<div id="logOut">
  <img src="pictures/arrow.svg" alt="Avatar" id="other" class="avatar">
<span>Log out</span>
</div>
</a>
</div>
<?php
}
?>
<br><br>
</div>
<script>
  $('#logOut').click(function () {  
location.href = 'reg/logout.php';
  });
</script>