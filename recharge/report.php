<table class="table"> 
   <thead>
     <tr>
         <th>Generation</th>
         <th>Today Income</th>
         <th>This Month</th>
         <th>Total</th>
     </tr>
   </thead>
<?php 
error_reporting(0);
     //total
    $total = "SELECT * FROM recharge_report WHERE user_id='$holder' and position=1 and status='Success'";
    $data = mysqli_query($db, $total);
    $run = mysqli_fetch_array($data);
               //last 30 days
       $check = "SELECT DATE_FORMAT(time, '%Y/%m/%d'), whole FROM recharge_report WHERE user_id = '$holder' AND position=1  AND status='Success' AND time BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
       $ok = mysqli_query($db, $check);
       $fetch_data = mysqli_fetch_array($ok);
                    //today
                    $date = date('Y/m/d');
                    $select_u = "SELECT * FROM recharge_report WHERE user_id='$holder' and time ='$date' and position =1  and status='Success'";
                    $done = mysqli_query($db, $select_u);
                   $find_data = mysqli_fetch_array($done);               
$a = $find_data['whole'];
$b = $fetch_data['whole'];
$c = $run['whole']; 
                  class Lvl1{
                    public $day, $month, $total;        
                     function repeat($day){
                    $this->day = $day;
                     return $this->day;
                    }
                    function replay(){
                      $this->month = $GLOBALS['b'];
                      return $this->month;                   
                     }
                     function again(){
                      $this->total = $GLOBALS['c'];
                      return $this->total;
                     }
                  }
                  $obj = new Lvl1;
                  $value1 = $obj->repeat($a);
                  $value2 = $obj->replay($b);
                  $value3 = $obj->again($c);

             
?>
  <tr>
  <td>Lvl 1</td>
  <td><?php echo $find_data['whole']; ?></td>
  <td><?php echo $fetch_data['whole']; ?></td>
  <td><?php echo $run['whole']; ?></td>
  </tr>
  <?php 
      //total
      $total = "SELECT * FROM recharge_report WHERE user_id='$holder' and position=2";
      $data = mysqli_query($db, $total);
      $run = mysqli_fetch_array($data);
 //last 30 days
 $check = "SELECT DATE_FORMAT(time, '%Y/%m/%d'), whole FROM recharge_report WHERE user_id = '$holder' AND position=2 AND time BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
 $ok = mysqli_query($db, $check);
 $fetch_data = mysqli_fetch_array($ok);
      $date = date('Y/m/d');
      $select_u = "SELECT * FROM recharge_report WHERE user_id='$holder' and time ='$date' and position =2";
      $done = mysqli_query($db, $select_u);
     $find_data = mysqli_fetch_array($done);
$a= $find_data["whole"];
$b = $fetch_data['whole'];
$c = $run['whole']; 
     class Lvl2 extends Lvl1{
function render(){
  return $this->repeat($GLOBALS['a']);
}
function cool(){
  return $this->replay($GLOBALS['b']);
}
function suffer(){
  return $this->again($GLOBALS['c']);
}
     }
    $obj2 = new Lvl2;
    $val1 = $obj2->render();
    $val2 = $obj2->cool();
    $val3 = $obj2->suffer();
     ?>
       <tr>
  <td>Lvl 2</td>
  <td><?php echo  $find_data["whole"]; ?></td>
  <td><?php echo $fetch_data['whole']; ?></td>
  <td><?php echo $run['whole']; ?></td>
  </tr>
  <?php
         //total
    $total = "SELECT * FROM recharge_report WHERE user_id='$holder' and position=3";
    $data = mysqli_query($db, $total);
    $run = mysqli_fetch_array($data);
 //last 30 days
 $check = "SELECT DATE_FORMAT(time, '%Y/%m/%d'), whole FROM recharge_report WHERE user_id = '$holder' AND position=3 AND time BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
 $ok = mysqli_query($db, $check);
 $fetch_data = mysqli_fetch_array($ok);
      //today
      $date = date('Y/m/d');
      $select_u = "SELECT * FROM recharge_report WHERE user_id='$holder' and time ='$date' and position =3";
      $done = mysqli_query($db, $select_u);
     $find_data = mysqli_fetch_array($done);
$a= $find_data["whole"];
$b = $fetch_data['whole'];
$c = $run['whole']; 
     class Lvl3 extends Lvl1{
function render(){
  return $this->repeat($GLOBALS['a']);
}
function cool(){
  return $this->replay($GLOBALS['b']);
}
function suffer(){
  return $this->again($GLOBALS['c']);
}
     }
    $obj3 = new Lvl3;
    $proper1 = $obj3->render();
    $proper2 = $obj3->cool();
    $proper3 = $obj3->suffer();

?>
<tr>
<td>Lvl 3</td>
<td><?php echo  $find_data["whole"]; ?></td>
<td><?php echo $fetch_data['whole']; ?></td>
<td><?php echo $run['whole']; ?></td>
</tr>
<?php 
         //total
    $total = "SELECT * FROM recharge_report WHERE user_id='$holder' and position=4";
    $data = mysqli_query($db, $total);
    $run = mysqli_fetch_array($data);
       //last 30 days
       $check = "SELECT DATE_FORMAT(time, '%Y/%m/%d'), whole FROM recharge_report WHERE user_id = '$holder' AND position=4 AND time BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
       $ok = mysqli_query($db, $check);
       $fetch_data = mysqli_fetch_array($ok);
      //today
      $date = date('Y/m/d');
      $select_u = "SELECT * FROM recharge_report WHERE user_id='$holder' and time ='$date' and position =4";
      $done = mysqli_query($db, $select_u);
     $find_data = mysqli_fetch_array($done);
     $a= $find_data["whole"];
$b = $fetch_data['whole'];
$c = $run['whole']; 
     class Lvl4 extends Lvl1{
function render(){
  return $this->repeat($GLOBALS['a']);
}
function cool(){
  return $this->replay($GLOBALS['b']);
}
function suffer(){
  return $this->again($GLOBALS['c']);
}
     }
    $obj4 = new Lvl4;
    $echo1 = $obj4->render();
    $echo2 = $obj4->cool();
    $echo3 = $obj4->suffer();
?>
<tr>
<td>Lvl 4</td>
<td><?php echo  $find_data["whole"]; ?></td>
<td><?php echo $fetch_data['whole']; ?></td>
<td><?php echo $run['whole']; ?></td>
</tr>
<?php 
    //total
    $total = "SELECT * FROM recharge_report WHERE user_id='$holder' and position=5";
    $data = mysqli_query($db, $total);
    $run = mysqli_fetch_array($data);
 //last 30 days
 $check = "SELECT DATE_FORMAT(time, '%Y/%m/%d'), whole FROM recharge_report WHERE user_id = '$holder' AND position=5 AND time BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
 $ok = mysqli_query($db, $check);
 $fetch_data = mysqli_fetch_array($ok);
      //today
      $date = date('Y/m/d');
      $select_u = "SELECT * FROM recharge_report WHERE user_id='$holder' and time ='$date' and position =5";
      $done = mysqli_query($db, $select_u);
     $find_data = mysqli_fetch_array($done);
     $a= $find_data["whole"];
$b = $fetch_data['whole'];
$c = $run['whole']; 
     class Lvl5 extends Lvl1{
function render(){
  return $this->repeat($GLOBALS['a']);
}
function cool(){
  return $this->replay($GLOBALS['b']);
}
function suffer(){
  return $this->again($GLOBALS['c']);
}
     }
    $obj5 = new Lvl5;
    $print1 = $obj5->render();
    $print2 = $obj5->cool();
    $print3 = $obj5->suffer();
?>
<tr>
<td>Lvl 5</td>
<td><?php echo  $find_data["whole"]; ?></td>
<td><?php echo $fetch_data['whole']; ?></td>
<td><?php echo $run['whole']; ?></td>
</tr>
<?php 
         //total
    $total = "SELECT * FROM recharge_report WHERE user_id='$holder' and position=6";
    $data = mysqli_query($db, $total);
    $run = mysqli_fetch_array($data);
      //last 30 days
 $check = "SELECT DATE_FORMAT(time, '%Y/%m/%d'), whole FROM recharge_report WHERE user_id = '$holder' AND position=6 AND time BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
 $ok = mysqli_query($db, $check);
 $fetch_data = mysqli_fetch_array($ok); 
      //today
      $date = date('Y/m/d');
      $select_u = "SELECT * FROM recharge_report WHERE user_id='$holder' and time ='$date' and position =6";
      $done = mysqli_query($db, $select_u);
     $find_data = mysqli_fetch_array($done);
     $a= $find_data["whole"];
$b = $fetch_data['whole'];
$c = $run['whole']; 
     class Lvl6 extends Lvl1{
function render(){
  return $this->repeat($GLOBALS['a']);
}
function cool(){
  return $this->replay($GLOBALS['b']);
}
function suffer(){
  return $this->again($GLOBALS['c']);
}
     }
    $obj6 = new Lvl6;
    $see1 = $obj6->render();
    $see2 = $obj6->cool();
    $see3 = $obj6->suffer();
?>
<tr>
<td>Lvl 6</td>
<td><?php echo  $find_data["whole"]; ?></td>
<td><?php echo $fetch_data['whole']; ?></td>
<td><?php echo $run['whole']; ?></td>
</tr>

<?php
    //total
    $total = "SELECT * FROM recharge_report WHERE user_id='$holder' and position=7 and status='Success'";
    $data = mysqli_query($db, $total);
    $run = mysqli_fetch_array($data);
               //last 30 days
       $check = "SELECT DATE_FORMAT(time, '%Y/%m/%d'), whole FROM recharge_report WHERE user_id = '$holder' AND position=7  AND status='Success' AND time BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
       $ok = mysqli_query($db, $check);
       $fetch_data = mysqli_fetch_array($ok);
                    //today
                    $date = date('Y/m/d');
                    $select_u = "SELECT * FROM recharge_report WHERE user_id='$holder' and time ='$date' and position =7  and status='Success'";
                    $done = mysqli_query($db, $select_u);
                   $find_data = mysqli_fetch_array($done);               
$a = $find_data['whole'];
$b = $fetch_data['whole'];
$c = $run['whole']; 
                  class Lvl7{
                    public $day, $month, $total;        
                     function repeat($day){
                    $this->day = $day;
                     return $this->day;
                    }
                    function replay(){
                      $this->month = $GLOBALS['b'];
                      return $this->month;                   
                     }
                     function again(){
                      $this->total = $GLOBALS['c'];
                      return $this->total;
                     }
                  }
                  $obj7 = new Lvl7;
                  $comand1 = $obj7->repeat($a);
                  $comand2 = $obj7->replay($b);
                  $comand3 = $obj7->again($c);
             
?>
  <tr>
  <td>Lvl 7</td>
  <td><?php echo $find_data['whole']; ?></td>
  <td><?php echo $fetch_data['whole']; ?></td>
  <td><?php echo $run['whole']; ?></td>
  </tr>

<?php
    //total
    $total = "SELECT * FROM recharge_report WHERE user_id='$holder' and position=8 and status='Success'";
    $data = mysqli_query($db, $total);
    $run = mysqli_fetch_array($data);
               //last 30 days
       $check = "SELECT DATE_FORMAT(time, '%Y/%m/%d'), whole FROM recharge_report WHERE user_id = '$holder' AND position=8  AND status='Success' AND time BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
       $ok = mysqli_query($db, $check);
       $fetch_data = mysqli_fetch_array($ok);
                    //today
                    $date = date('Y/m/d');
                    $select_u = "SELECT * FROM recharge_report WHERE user_id='$holder' and time ='$date' and position =8  and status='Success'";
                    $done = mysqli_query($db, $select_u);
                   $find_data = mysqli_fetch_array($done);               
$a = $find_data['whole'];
$b = $fetch_data['whole'];
$c = $run['whole']; 
                  class Lvl8{
                    public $day, $month, $total;        
                     function repeat($day){
                    $this->day = $day;
                     return $this->day;
                    }
                    function replay(){
                      $this->month = $GLOBALS['b'];
                      return $this->month;                   
                     }
                     function again(){
                      $this->total = $GLOBALS['c'];
                      return $this->total;
                     }
                  }
                  $obj8 = new Lvl8;
                  $define1 = $obj8->repeat($a);
                  $define2 = $obj8->replay($b);
                  $define3 = $obj8->again($c);

             
?>
  <tr>
  <td>Lvl 8</td>
  <td><?php echo $find_data['whole']; ?></td>
  <td><?php echo $fetch_data['whole']; ?></td>
  <td><?php echo $run['whole']; ?></td>
  </tr>
<?php
    //total
    $total = "SELECT * FROM recharge_report WHERE user_id='$holder' and position=9 and status='Success'";
    $data = mysqli_query($db, $total);
    $run = mysqli_fetch_array($data);
               //last 30 days
       $check = "SELECT DATE_FORMAT(time, '%Y/%m/%d'), whole FROM recharge_report WHERE user_id = '$holder' AND position=9  AND status='Success' AND time BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
       $ok = mysqli_query($db, $check);
       $fetch_data = mysqli_fetch_array($ok);
                    //today
                    $date = date('Y/m/d');
                    $select_u = "SELECT * FROM recharge_report WHERE user_id='$holder' and time ='$date' and position =9  and status='Success'";
                    $done = mysqli_query($db, $select_u);
                   $find_data = mysqli_fetch_array($done);               
$a = $find_data['whole'];
$b = $fetch_data['whole'];
$c = $run['whole']; 
                  class Lvl9{
                    public $day, $month, $total;        
                     function repeat($day){
                    $this->day = $day;
                     return $this->day;
                    }
                    function replay(){
                      $this->month = $GLOBALS['b'];
                      return $this->month;                   
                     }
                     function again(){
                      $this->total = $GLOBALS['c'];
                      return $this->total;
                     }
                  }
                  $obj9 = new Lvl9;
                  $do1 = $obj9->repeat($a);
                  $do2 = $obj9->replay($b);
                  $do3 = $obj9->again($c);

             
?>
  <tr>
  <td>Lvl 9</td>
  <td><?php echo $find_data['whole']; ?></td>
  <td><?php echo $fetch_data['whole']; ?></td>
  <td><?php echo $run['whole']; ?></td>
  </tr>
  <?php
      //total
      $total = "SELECT * FROM recharge_report WHERE user_id='$holder' and position=10 and status='Success'";
      $data = mysqli_query($db, $total);
      $run = mysqli_fetch_array($data);
                 //last 30 days
         $check = "SELECT DATE_FORMAT(time, '%Y/%m/%d'), whole FROM recharge_report WHERE user_id = '$holder' AND position=10  AND status='Success' AND time BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
         $ok = mysqli_query($db, $check);
         $fetch_data = mysqli_fetch_array($ok);
                      //today
                      $date = date('Y/m/d');
                      $select_u = "SELECT * FROM recharge_report WHERE user_id='$holder' and time ='$date' and position =10  and status='Success'";
                      $done = mysqli_query($db, $select_u);
                     $find_data = mysqli_fetch_array($done);               
  $a = $find_data['whole'];
  $b = $fetch_data['whole'];
  $c = $run['whole']; 
                    class Lvl10{
                      public $day, $month, $total;        
                       function repeat($day){
                      $this->day = $day;
                       return $this->day;
                      }
                      function replay(){
                        $this->month = $GLOBALS['b'];
                        return $this->month;                   
                       }
                       function again(){
                        $this->total = $GLOBALS['c'];
                        return $this->total;
                       }
                    }
                    $obj10 = new Lvl10;
                    $mind1 = $obj10->repeat($a);
                    $mind2 = $obj10->replay($b);
                    $mind3 = $obj10->again($c);
  
               
  ?>
    <tr>
    <td>Lvl 10</td>
    <td><?php echo $find_data['whole']; ?></td>
    <td><?php echo $fetch_data['whole']; ?></td>
    <td><?php echo $run['whole']; ?></td>
    </tr>
<tr>
<td>Whole</td>
<td><?php echo $value1+$val1+$proper1+$echo1+$print1+$see1+$comand1+$define1+$do1+$mind1;?></td>
<td><?php echo $value2+$val2+$proper2+$echo2+$print2+$see2+$comand2+$define2+$do2+$mind2; ?></td>
<td><?php echo $value3+$val3+$proper3+$echo3+$print3+$see3+$comand3+$define3+$do3+$mind3; ?></td>
</tr>
                    </table>