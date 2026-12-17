<button onclick="initial('vendor_history')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">History</span></button>
<br>
<table class="table">
<tr>
<th>Customer Name</th>
<th>Customer Number</th>
<th>Comission</th>
<th>Amount</th>
<th>Time & Date</th>
</tr>
<?php 
 $selection = "SELECT * FROM user_request WHERE vendor='$holder' and status = 'accept'";
 $act = mysqli_query($db, $selection);
 while($holding = mysqli_fetch_array($act)){		
?>
<tr>
<td><?php echo $holding['name']  ?></td>
<td><?php echo $holding['number']  ?></td>
<td><?php echo $holding['give']  ?></td>
<td><?php echo $holding['amount']  ?></td>
<td><?php echo $holding['time']  ?></td>
</tr>
<?php
}
 ?>
</table>
    