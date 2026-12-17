<button onclick="initial('pending_reqst')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Pending Request</span></button>
<br>
<table class="table">
<thead>
<tr>
   <th>Name</th>
   <th>Number</th>
   <th>Amount</th>
   <th>Action</th>
   </tr>
</thead>
<?php                   
$selection = "SELECT * FROM user_request WHERE vendor='$holder'";
$act = mysqli_query($db, $selection);
while($holding = mysqli_fetch_array($act)){
if($holding['status'] == 'accept'|| $holding['status'] == 'reject'){
}else{
?>
<tr>
<td><?php echo $holding['name']; ?></td>
<td><?php echo $holding['number']; ?></td>
<td><?php echo $holding['amount']; ?></td> 
<td><button id="Pan_btn" onclick="pending_request('accept', <?php echo $holding['id']; ?>, <?php echo $holding['user_id']; ?>, <?php echo $holding['amount']; ?>)" style="padding: 3px 7px;border:none;font-size: 20px;" class="btn"><i style="color:#009688;" class="far fa-check-circle"></i></button><button id="Pan_btn" onclick="pending_request('reject', <?php echo $holding['id']; ?>, <?php echo $holding['user_id']; ?>, <?php echo $holding['amount']; ?>)" style="padding: 3px 7px;border:none;font-size: 20px;" class="btn"><i style="color: #f44336;" class="far fa-times-circle"></i></button></td>
</tr>
<?php
} 
?>
<?php
} ?>
</table>