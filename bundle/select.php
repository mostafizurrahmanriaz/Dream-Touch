<?php
require('../db.php');
if(isset($_POST['user'])){
$holder = $_POST['user'];
$offer = $_POST['offer'];
$easy = mysqli_query($db, "SELECT * FROM offer WHERE id = $offer");
$hard = mysqli_fetch_array($easy);
?>
<button onclick="initial('pro_s')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Back</span></button>

<form id="offferForm">
<label for="offer_number">Number</label>
<input type="number" placeholder="Phone number" onchange="offer_number(this)" class='offer_number'>
<label for="o_prize">Amount</label>
<input type="number" id='o_prize' value='<?php echo $hard['prize']; ?>' readonly>
</form>
<button onclick="offer_submit(this, <?php echo $hard['prize']; ?>, <?php echo $hard['id']; ?>)" class='btn info' style="padding: 11px 0px;margin:0px">Submit</button>
<br>
<br>
<h4 style="text-align: center;">History</h4>
        <?php 
    $quick = "SELECT * FROM offer_data  WHERE user ='$holder' order by id DESC";
$back = mysqli_query($db, $quick);
while($simple = mysqli_fetch_array($back)){
$who = $simple['offer'];

$draw = "SELECT * FROM offer WHERE id = '$who'";
$load = mysqli_query($db, $draw);
$speed = mysqli_fetch_array($load);

?>
<div class="full-grid" style="margin-bottom: 6px;">
<div class="fg-container" style="padding-bottom: 2px;padding-top: 2px;box-shadow:none;">
<div class="grid-container" style="grid-template-columns: auto auto auto;">
<div style="box-shadow: none;padding:0px;font-weight: 600;"><?php echo $simple['phone'] ?></div>
<div style="box-shadow: none;padding:0px;"></div>
<div style="box-shadow: none;padding:0px;text-align: right;"><?php echo date("d-m-y",$simple['time']); ?></div>
<div style="box-shadow: none;padding:0px;margin: -14px 0px;color: #8c9094;"><?php echo $speed['details']; ?></div>
<div style="box-shadow: none;padding:0px;"></div>
<div style="box-shadow: none;padding:0px;margin: -14px 0px;text-align: right;">
<?php 
if($simple['status'] == 'Pending'){
?>
<span style="color: red;text-transform:uppercase;font-weight: 600;">Pending</span>
<?php
}elseif($simple['status'] == 'Success'){
?>
<span style="color: green;text-transform:uppercase;font-weight: 600;">Success</span>
<?php
}
?>
</div>
<div style="box-shadow: none;padding:0px;color: #8c9094;">Amount: 120 Tk</div>
</div>
</div>
</div>
<hr class='h' style="border-top: 1px solid #d8d1d1;">
    <?php
}
?>
<?php
}
?>
