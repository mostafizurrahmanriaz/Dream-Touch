<?php
require('../db.php');
if(isset($_POST['user'])){
$holder = $_POST['user'];
?>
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