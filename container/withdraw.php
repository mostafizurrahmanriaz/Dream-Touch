<?php
require('../db.php');
if(isset($_POST['user'])){
$holder = $_POST['user'];
?>
<button onclick="initial('all')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Back to menu</span></button>
<div style="text-align: center;"><span style="border-bottom: 1px solid dodgerblue;text-transform: uppercase;font-weight: 600;">Withdraw</span></div>
<select class="Withdraw">
  <option selected>Select</option>
<option>Bkash</option>
<option>Nagad</option>
<option>Rocket</option>
<option>Bank</option>
</select>
<input type="number" class="w-number" placeholder="Phone number">
<input type="number" class="w-amount" placeholder="Amount">
<button onclick="withdraw(this)" class="btn info" style="text-align: center;padding: 9px 28px;margin:0px;">Submit</button>
<br>
<br>
<table id="Withdraw_table" class="table"> 
<tr>
<th>Number</th>
<th>Amount</th>
<th>Method</th>
<th>Status</th>
</tr>
<?php
$five = "SELECT * FROM withdraw WHERE user_id ='$holder' order by id DESC";
$whole = mysqli_query($db, $five) or die('Not connected'); 
while($db_check = mysqli_fetch_array($whole)){
$number = $db_check['number'];
$amount = $db_check['amount'];
$method = $db_check['method'];
$status = $db_check['status'];
?>
<tr>
<td><?php echo $number; ?></td>
<td><?php echo $amount; ?></td>
<td><?php echo $method; ?></td>
<td><?php echo $status; ?></td>
</tr>
<?php 
}
?>
</table>
<?php
}
?>