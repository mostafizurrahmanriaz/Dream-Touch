<?php
require('../db.php');
if(isset($_POST['user'])){
$holder = $_POST['user'];
?>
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