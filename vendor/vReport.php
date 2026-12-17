<button onclick="initial('vendor_report')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Report</span></button>
<br>
<table class="table"> 
     <tr>
         <th>Generation</th>
         <th>Today Income</th>
         <th>This Month</th>
         <th>Total</th>
     </tr>

 <?php
 error_reporting(0);
                  //total
    $total = "SELECT * FROM outlet_history WHERE user_id='$holder' and position=1";
    $data = mysqli_query($db, $total);
    $run = mysqli_fetch_array($data);
               //last 30 days
       $check = "SELECT DATE_FORMAT(time, '%Y/%m/%d'), total FROM outlet_history WHERE user_id = '$holder' AND position=1 AND time BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
       $ok = mysqli_query($db, $check);
       $fetch_data = mysqli_fetch_array($ok);
                    //today
                    $date = date('Y/m/d');
                    $select_u = "SELECT * FROM outlet_history WHERE user_id='$holder' and time ='$date' and position =1";
                    $done = mysqli_query($db, $select_u);
                   $find_data = mysqli_fetch_array($done);
?>
  <tr>
  <td>Lvl 1</td>
  <td><?php echo  $find_data["total"]; ?></td>
  <td><?php echo $fetch_data['total']; ?></td>
  <td><?php echo $run['total']; ?></td>
  </tr>
  <?php 
      //total
      $total = "SELECT * FROM outlet_history WHERE user_id='$holder' and position=2";
      $data = mysqli_query($db, $total);
      $run = mysqli_fetch_array($data);
 //last 30 days
 $check = "SELECT DATE_FORMAT(time, '%Y/%m/%d'), total FROM outlet_history WHERE user_id = '$holder' AND position=2 AND time BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
 $ok = mysqli_query($db, $check);
 $fetch_data = mysqli_fetch_array($ok);
      $date = date('Y/m/d');
      $select_u = "SELECT * FROM outlet_history WHERE user_id='$holder' and time ='$date' and position =2";
      $done = mysqli_query($db, $select_u);
     $find_data = mysqli_fetch_array($done);
     ?>
       <tr>
  <td>Lvl 2</td>
  <td><?php echo  $find_data["total"]; ?></td>
  <td><?php echo $fetch_data['total']; ?></td>
  <td><?php echo $run['total']; ?></td>
  </tr>
     <?php
         //total
    $total = "SELECT * FROM outlet_history WHERE user_id='$holder' and position=3";
    $data = mysqli_query($db, $total);
    $run = mysqli_fetch_array($data);
 //last 30 days
 $check = "SELECT DATE_FORMAT(time, '%Y/%m/%d'), total FROM outlet_history WHERE user_id = '$holder' AND position=3 AND time BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
 $ok = mysqli_query($db, $check);
 $fetch_data = mysqli_fetch_array($ok);
      //today
      $date = date('Y/m/d');
      $select_u = "SELECT * FROM outlet_history WHERE user_id='$holder' and time ='$date' and position =3";
      $done = mysqli_query($db, $select_u);
     $find_data = mysqli_fetch_array($done);
?>
<tr>
<td>Lvl 3</td>
<td><?php echo  $find_data["total"]; ?></td>
<td><?php echo $fetch_data['total']; ?></td>
<td><?php echo $run['total']; ?></td>
</tr>
<?php 
         //total
    $total = "SELECT * FROM outlet_history WHERE user_id='$holder' and position=4";
    $data = mysqli_query($db, $total);
    $run = mysqli_fetch_array($data);
       //last 30 days
       $check = "SELECT DATE_FORMAT(time, '%Y/%m/%d'), total FROM outlet_history WHERE user_id = '$holder' AND position=4 AND time BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
       $ok = mysqli_query($db, $check);
       $fetch_data = mysqli_fetch_array($ok);
      //today
      $date = date('Y/m/d');
      $select_u = "SELECT * FROM outlet_history WHERE user_id='$holder' and time ='$date' and position =4";
      $done = mysqli_query($db, $select_u);
     $find_data = mysqli_fetch_array($done);
?>
<tr>
<td>Lvl 4</td>
<td><?php echo  $find_data["total"]; ?></td>
<td><?php echo $fetch_data['total']; ?></td>
<td><?php echo $run['total']; ?></td>
</tr>
<?php 
    //total
    $total = "SELECT * FROM outlet_history WHERE user_id='$holder' and position=5";
    $data = mysqli_query($db, $total);
    $run = mysqli_fetch_array($data);
 //last 30 days
 $check = "SELECT DATE_FORMAT(time, '%Y/%m/%d'), total FROM outlet_history WHERE user_id = '$holder' AND position=5 AND time BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
 $ok = mysqli_query($db, $check);
 $fetch_data = mysqli_fetch_array($ok);
      //today
      $date = date('Y/m/d');
      $select_u = "SELECT * FROM outlet_history WHERE user_id='$holder' and time ='$date' and position =5";
      $done = mysqli_query($db, $select_u);
     $find_data = mysqli_fetch_array($done);
?>
<tr>
<td>Lvl 5</td>
<td><?php echo  $find_data["total"]; ?></td>
<td><?php echo $fetch_data['total']; ?></td>
<td><?php echo $run['total']; ?></td>
</tr>
<?php 
         //total
    $total = "SELECT * FROM outlet_history WHERE user_id='$holder' and position=6";
    $data = mysqli_query($db, $total);
    $run = mysqli_fetch_array($data);
      //last 30 days
 $check = "SELECT DATE_FORMAT(time, '%Y/%m/%d'), total FROM outlet_history WHERE user_id = '$holder' AND position=6 AND time BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
 $ok = mysqli_query($db, $check);
 $fetch_data = mysqli_fetch_array($ok); 
      //today
      $date = date('Y/m/d');
      $select_u = "SELECT * FROM outlet_history WHERE user_id='$holder' and time ='$date' and position =6";
      $done = mysqli_query($db, $select_u);
     $find_data = mysqli_fetch_array($done);
?>
<tr>
<td>Lvl 6</td>
<td><?php echo  $find_data["total"]; ?></td>
<td><?php echo $fetch_data['total']; ?></td>
<td><?php echo $run['total']; ?></td>
</tr>
<?php 
          //total
          $total = "SELECT * FROM outlet_history WHERE user_id='$holder' and position=7";
          $data = mysqli_query($db, $total);
          $run = mysqli_fetch_array($data);
            //last 30 days
       $check = "SELECT DATE_FORMAT(time, '%Y/%m/%d'), total FROM outlet_history WHERE user_id = '$holder' AND position=7 AND time BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
       $ok = mysqli_query($db, $check);
       $fetch_data = mysqli_fetch_array($ok); 
            //today
            $date = date('Y/m/d');
            $select_u = "SELECT * FROM outlet_history WHERE user_id='$holder' and time ='$date' and position =7";
            $done = mysqli_query($db, $select_u);
           $find_data = mysqli_fetch_array($done);
   ?>
   <tr>
   <td>Lvl 7</td>
   <td><?php echo  $find_data["total"]; ?></td>
   <td><?php echo $fetch_data['total']; ?></td>
   <td><?php echo $run['total']; ?></td>
   </tr>
   <?php           
    //total
    $total = "SELECT * FROM outlet_history WHERE user_id='$holder' and position=8";
    $data = mysqli_query($db, $total);
    $run = mysqli_fetch_array($data);
      //last 30 days
 $check = "SELECT DATE_FORMAT(time, '%Y/%m/%d'), total FROM outlet_history WHERE user_id = '$holder' AND position=8 AND time BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
 $ok = mysqli_query($db, $check);
 $fetch_data = mysqli_fetch_array($ok); 
      //today
      $date = date('Y/m/d');
      $select_u = "SELECT * FROM outlet_history WHERE user_id='$holder' and time ='$date' and position =8";
      $done = mysqli_query($db, $select_u);
     $find_data = mysqli_fetch_array($done);
?>
<tr>
<td>Lvl 8</td>
<td><?php echo  $find_data["total"]; ?></td>
<td><?php echo $fetch_data['total']; ?></td>
<td><?php echo $run['total']; ?></td>
</tr>
<?php             
                   
       //total
       $total = "SELECT * FROM outlet_history WHERE user_id='$holder' and position=9";
       $data = mysqli_query($db, $total);
       $run = mysqli_fetch_array($data);
         //last 30 days
    $check = "SELECT DATE_FORMAT(time, '%Y/%m/%d'), total FROM outlet_history WHERE user_id = '$holder' AND position=9 AND time BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
    $ok = mysqli_query($db, $check);
    $fetch_data = mysqli_fetch_array($ok); 
         //today
         $date = date('Y/m/d');
         $select_u = "SELECT * FROM outlet_history WHERE user_id='$holder' and time ='$date' and position =9";
         $done = mysqli_query($db, $select_u);
        $find_data = mysqli_fetch_array($done);
?>
<tr>
<td>Lvl 9</td>
<td><?php echo  $find_data["total"]; ?></td>
<td><?php echo $fetch_data['total']; ?></td>
<td><?php echo $run['total']; ?></td>
</tr>
<?php                   
       
    //total
    $total = "SELECT * FROM outlet_history WHERE user_id='$holder' and position=10";
    $data = mysqli_query($db, $total);
    $run = mysqli_fetch_array($data);
      //last 30 days
 $check = "SELECT DATE_FORMAT(time, '%Y/%m/%d'), total FROM outlet_history WHERE user_id = '$holder' AND position=10 AND time BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
 $ok = mysqli_query($db, $check);
 $fetch_data = mysqli_fetch_array($ok); 
      //today
      $date = date('Y/m/d');
      $select_u = "SELECT * FROM outlet_history WHERE user_id='$holder' and time ='$date' and position =10";
      $done = mysqli_query($db, $select_u);
     $find_data = mysqli_fetch_array($done);
?>
<tr>
<td>Lvl 10</td>
<td><?php echo  $find_data["total"]; ?></td>
<td><?php echo $fetch_data['total']; ?></td>
<td><?php echo $run['total']; ?></td>
</tr>
 </table>