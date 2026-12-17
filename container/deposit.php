<?php
require('../db.php');
if(isset($_POST['user'])){
$holder = $_POST['user'];
?>
<button onclick="initial('all')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Back to menu</span></button>
<div style="text-align: center;"><span style="border-bottom: 1px solid dodgerblue;text-transform: uppercase;font-weight: 600;">Deposit</span></div>
<br>
<div style="margin-bottom: 5px;">Bkash/Nagad/Rocket personal number:</div>
<div style="color: #f44336;font-weight: 600;">01890484896</div>
<select class="deposit">
<option selected>Select</option>
<option>Bkash</option>
<option>Nagad</option>
<option>Rocket</option>
<option>Bank</option>
</select>
<input type="number" class="d-number" placeholder="Phone number">
<input type="number" class="d-amount" placeholder="Amount">
<input type="text" class="trnx" placeholder="Trnx">
<button onclick="deposit(this)" class="btn info" style="text-align: center;padding: 9px 28px;margin:0px;">Submit</button>
<br>
<br>
<table class="table" id="DjDeposit"> 
<tr>
<th>Number</th>
<th>Trnx Id</th>
<th>Amount</th>
<th>Method</th>
<th>Status</th>
</tr>
<?php
$five = "SELECT * FROM payment WHERE user_id ='$holder' order by id DESC";
$whole = mysqli_query($db, $five) or die('Not connected'); 
while($db_check = mysqli_fetch_array($whole)){
$sender_number = $db_check['sender_number'];
$trnx = $db_check['trnx_id'];
$amount = $db_check['amount'];
$method = $db_check['method'];
$id = $db_check['id'];

?>
<tr>
<td><?php echo $sender_number; ?></td>
<td><?php echo $trnx; ?></td>
<td><?php echo $amount; ?></td>
<td><?php echo $method; ?></td>
<td><?php echo $db_check['status']; ?></td>
</tr>
<?php 
}
?>
</table>
<?php
}
?>