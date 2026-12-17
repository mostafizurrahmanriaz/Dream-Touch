<?php
require('../db.php');
if(isset($_POST['bundle'])){
$holder = $_POST['bundle'];
?>
<button onclick="initial('recharge')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Back</span></button>
<?php
$easy = mysqli_query($db, "SELECT * FROM offer");
while($hard = mysqli_fetch_array($easy)){
if($hard['status'] == 'Active'){
?>
<div onclick="offer(<?php echo $hard['id']; ?>)" class="full-grid" style="margin: 8px 0px;">
<div class="fg-container">
<div class="home-flex">
<div style="box-shadow: none;padding:0px;text-align:left;font-size: 14px;margin: -7px 0px;padding-bottom: 17px;">
<?php
if($hard['operator'] == 'robi'){
?>
<img src="pictures/op/robi.svg" alt="robi"  style="margin: 0px 1px;width:20px;">
<?php
}elseif($hard['operator'] == 'airtel'){
?>
<img src="pictures/op/airtel.svg" alt="airtel"  style="margin: 0px 1px;width:20px;">
<?php
}elseif($hard['operator'] == 'gp'){
?>
<img src="pictures/op/gp.svg" alt="gp"  style="margin: 0px 1px;width:20px;">
<?php
}elseif($hard['operator'] == 'bl'){
?>
<img src="pictures/op/bl.svg" alt="bl"  style="margin: 0px 1px;width:20px;">
<?php
}elseif($hard['operator'] == 'tl'){
?>
<img src="pictures/op/tl.svg" alt="tl"  style="margin: 0px 1px;width:20px;">
<?php
}
?>
<span style="margin-bottom: 5px;font-size: 16px;"><?php echo $hard['details']; ?></span>
<h4 style="margin: -18px 0px;font-weight: 100;color: #3c3c3c;">Comission: <?php echo $hard['comission']; ?> TK</h4>
</div>
<div style="box-shadow: none;padding:0px;"></div>
<div style="box-shadow: none;padding:0px;text-align:right"><button style="font-size: 15px;text-align: right;padding: 5px;margin: -3px -17px;border: none;background: dodgerblue;color: white;"><?php echo $hard['prize']; ?> TK</button></div>
</div>
</div>
</div>
<!--children service-->
<div id="c-s-div" style="display: none;" class="children-service">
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
<?php
}
}
}
?>
