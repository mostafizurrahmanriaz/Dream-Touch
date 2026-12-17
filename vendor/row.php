<table class="table">
<tr>
<th>Income Source</th>
<th>From</th>
<th>Comission</th>
<th>Action</th>
</tr>
<?php
$offset = ($page-1)*10;
$same = "SELECT * FROM outlet_history WHERE user_id='$holder'  order by id DESC LIMIT $offset, 10";
$but = mysqli_query($db, $same);
while($holding = mysqli_fetch_array($but)){		
$vendor = $holding['vendor'];


$selection = "SELECT * FROM vendor WHERE id='$vendor'";
$act = mysqli_query($db, $selection);
    

while($going = mysqli_fetch_array($act)){?>
<tr>
<td>Vendor Comission</td>
<td><?php echo $going['shop_name']; ?></td>
<td><?php echo $holding['get']; ?></td>
<td><button onclick="vendor_view(<?php echo $holding['id']; ?>)" class="btn info" style="padding: 0px 3px;border:none;font-size: 13px;font-family: -webkit-pictograph;">Details</button></td>
</tr>
<?php
}
}
?>
</table>