<button onclick="initial('vendor_history')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">History</span></button>
<br>
<select id="row" onchange="row()">
<?php
$selection = "SELECT * FROM outlet_history WHERE user_id='$holder'";
$act = mysqli_query($db, $selection);
$rows = mysqli_num_rows($act);
$count = round($rows/10);
for($i = 1; $i<$count; $i++){
?>
<option><?php echo $i; ?></option>
<?php
}
?>
</select>
<div class="table-import">
<table class="table">
<tr>
<th>Income Source</th>
<th>From</th>
<th>Comission</th>
<th>Action</th>
</tr>
<?php
$selection = "SELECT * FROM outlet_history WHERE user_id='$holder'";
$act = mysqli_query($db, $selection);
$rows = mysqli_num_rows($act);

if($rows>0){
$same = "SELECT * FROM outlet_history WHERE user_id='$holder'  order by id DESC LIMIT 1, 10";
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
}}
?>
</table>
</div>
<br>
<table  class="table">
<tr>
<th>Income Source</th>
<th>From</th>
<th>Comission</th>
</tr>
<?php
$true = "SELECT * FROM reffer_discount WHERE reffer_id='$holder' order by id DESC";
$false = mysqli_query($db, $true);
if($count = mysqli_num_rows($false)>0){
while($took = mysqli_fetch_array($false)){
$store_shop = $took['shop'];
$into = "SELECT * FROM vendor WHERE id='$store_shop'";
$the = mysqli_query($db, $into);
$code = mysqli_fetch_array($the);
?>
<tr>
<td>
<?php  echo $took['source']; ?></td>	
<td><?php echo $code['shop_name']; ?></td>
<td><?php echo $took['reffer_c']; ?></td>
</tr>
   <?php                                         
}  
}
?>
</table>