<button onclick="initial('status')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Status</span></button>
<br>
<table class="table">
   <tr>
   <th>Shop Name</th>
   <th>Amount</th>
   <th>Status</th>
   <th>Time</th>
   </tr>
            <?php                   
                    $selection = "SELECT * FROM user_request WHERE user_id='$holder' order by id DESC";
$act = mysqli_query($db, $selection);

while($holding = mysqli_fetch_array($act)){
    $vendor = $holding['vendor'];
    $new = "SELECT * FROM vendor WHERE id='$vendor'";
    $work = mysqli_query($db, $new);
while($family = mysqli_fetch_array($work)){
    if(mysqli_num_rows($act)>0){
        $vendor = $holding['id'];
                    ?>
 
   <tr>
   <td><?php echo $family['shop_name']; ?></td>
   <td><?php echo $holding['amount']; ?></td>
   <td>
   <?php
     if($holding['status'] === 'accept' || $holding['status'] === 'Reject'){
         echo ucfirst($holding['status']);
     }else{
         echo "Pending";
     }
   
   ?>
   </td>
   <td><?php echo $holding['time']; ?></td>
   </tr>
       


<?php

}}}
?>
</table>