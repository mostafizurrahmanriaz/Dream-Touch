<button onclick="initial('vendor_details')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Details</span></button>
<br>
<?php
//first outlet vendor comssion lvl management
    $into = "SELECT * FROM outlet_history WHERE id='$unique'";
    $the = mysqli_query($db, $into);
    $code = mysqli_fetch_array($the); 
    $position = $code['position']; 
    $my_name = $code['my_lvl'];
    $date_time = $code['time'];
    // 
    $separate = "SELECT * FROM user WHERE user_id='$my_name'";
    $old = mysqli_query($db, $separate);
    $getting = mysqli_fetch_array($old); 
    $name = $getting['name'];
    switch($position){
        case 1:
            $lvl = 'Self';  
            break;  
        case 2:
            $lvl = 1;  
            break;
       case 3:
          $lvl = 2;  
         break;
         case 4:
          $lvl = 3;  
          break;
         case 5:
           $lvl = 4;  
              break;
         case 6:
             $lvl = 5; 
             break; 
         case 7:
         $lvl = 6;  
            break;
            case 8:
           $lvl = 7;  
            break;
             case 9:
            $lvl = 8;  
              break;
            case 10:
           $lvl = 9;     
    } 
?>

 <table class="table">             
<tr>
<th>Lvl</th>
<th>Name</th>
<th>Time</th>
</tr>        
<tr>
<td><?php echo $lvl; ?></td>
<td><?php echo $name; ?></td>
<td><?php echo $date_time;?></td>
</tr>
</table>