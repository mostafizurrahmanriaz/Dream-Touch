<?php
require('../db.php');
if(isset($_POST['user'])){
$holder = $_POST['user'];
$phone = $_POST['phone'];
?>
<button onclick="initial('all')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Back to menu</span></button>
<div class="b_tab">
  <div><button class="b-links" onclick="Open_b(event, `transfer1`)" id="fastest">Balance Transfer</button></div>
  <div><button class="b-links" onclick="Open_b(event, `transfer2`)">Transfer History</div>
  <div><button class="b-links" onclick="Open_b(event, `transfer3`)">Receive History</button></div>
</div>
<hr class="h">
<div id="transfer1" class="b-tab" style="display: block;">
<form style="margin: 12px;">
<label for="type">Method</label>
<select name="type" id="type">
<option>Stock Balance</option>
<option>Earning Balance</option>
</select>
  <label class='phone_number' for="">Phone Number</label>
  <input type="number" class='phone_number' id="phone" name="phone" placeholder="Number">
  <label for="">Amount</label>
  <input type="number" id="amount" name="amount" placeholder="Amount">
</form>
<button id="balance" onclick="balance()" style="text-align: center;margin: -3px 11px;padding: 9px 21px;width: 94%;" class="btn info">Submit</button>
<br>
</div>
<div id="transfer2" class="b-tab">
<!--transfer history-->
<table class="table"> 
<tr>
<th>Number</th>
<th>Name</th>
<th>Give</th>
<th>Method</th>
<th>Time</th>
</tr>
<?php
$five = "SELECT * FROM transfer WHERE user_id ='$holder'";
$whole = mysqli_query($db, $five) or die('Not connected'); 
while($db_check = mysqli_fetch_array($whole)){
$number = $db_check['phone'];
$amount = $db_check['amount'];
$name = $db_check['name'];
$time = $db_check['time'];
?>
<tr>
<td><?php echo $number; ?></td>
<td><?php echo $name; ?></td>
<td><?php echo $amount; ?></td>
<td><?php echo $db_check['method']; ?></td>
<td><?php echo $time; ?></td>
</tr>
<?php 
}
?>
</table>
<!--end-->
</div>
<div id="transfer3" class="b-tab">
<!--recieve history-->
<table class="table"> 
<tr>
<th>User Id</th>
<th>From</th>
<th>Got</th>
<th>Time</th>
</tr>
<?php
$five = "SELECT * FROM transfer WHERE phone ='$phone'";
$whole = mysqli_query($db, $five) or die('Not connected'); 
while($db_check = mysqli_fetch_array($whole)){
$user_id = $db_check['user_id'];
$amount = $db_check['amount'];
$time = $db_check['time'];

$cool = "SELECT * FROM user WHERE user_id ='$user_id'";
$some = mysqli_query($db, $cool) or die('Not connected'); 
while($dot = mysqli_fetch_array($some)){
?>
<tr>
<td><?php echo $user_id; ?></td>
<td><?php echo $dot['name']; ?></td>
<td><?php echo $amount; ?></td>
<td><?php echo $time; ?></td>
</tr>
<?php 
}}
?>
</table>
<!--end-->
</div>
<script>
  //check balance transfer method
  $(document).ready(function() {
    $('#type').change(function() {
      var type = $(this).val();
      switch (type) {
        case 'Earning Balance':
          $('.phone_number').hide();
          break;  
          default :
          $('.phone_number').show();
          break;
      }
    });
  });
  </script>
<?php
}
?>