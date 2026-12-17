<?php
if(isset($_POST['user'])){
$holder = $_POST['user'];
?>
<button onclick="initial('all')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Report</span></button>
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
    $total = "SELECT * FROM premium_history WHERE user_id='$holder' and position=1";
    $data = mysqli_query($db, $total);
    $run = mysqli_fetch_array($data);
               //last 30 days
       $check = "SELECT DATE_FORMAT(date, '%Y/%m/%d'), total FROM premium_history WHERE user_id = '$holder' AND position=1 AND date BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
       $ok = mysqli_query($db, $check);
       $fetch_data = mysqli_fetch_array($ok);
                    //today
                    $date = date('Y/m/d');
                    $select_u = "SELECT * FROM premium_history WHERE user_id='$holder' and date ='$date' and position =1";
                    $done = mysqli_query($db, $select_u);
                   $find_data = mysqli_fetch_array($done);
                   $a = $find_data["total"];
$b = $fetch_data['total'];
$c = $run['total']; 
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
  <td><?php echo  $find_data["total"]; ?></td>
  <td><?php echo $fetch_data['total']; ?></td>
  <td><?php echo $run['total']; ?></td>
  </tr>
  <?php 
      //total
      $total = "SELECT * FROM premium_history WHERE user_id='$holder' and position=2";
      $data = mysqli_query($db, $total);
      $run = mysqli_fetch_array($data);
 //last 30 days
 $check = "SELECT DATE_FORMAT(date, '%Y/%m/%d'), total FROM premium_history WHERE user_id = '$holder' AND position=2 AND date BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
 $ok = mysqli_query($db, $check);
 $fetch_data = mysqli_fetch_array($ok);
      $date = date('Y/m/d');
      $select_u = "SELECT * FROM premium_history WHERE user_id='$holder' and date ='$date' and position =2";
      $done = mysqli_query($db, $select_u);
     $find_data = mysqli_fetch_array($done);
     $a= $find_data["total"];
$b = $fetch_data['total'];
$c = $run['total']; 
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
  <td><?php echo  $find_data["total"]; ?></td>
  <td><?php echo $fetch_data['total']; ?></td>
  <td><?php echo $run['total']; ?></td>
  </tr>
     <?php
         //total
    $total = "SELECT * FROM premium_history WHERE user_id='$holder' and position=3";
    $data = mysqli_query($db, $total);
    $run = mysqli_fetch_array($data);
 //last 30 days
 $check = "SELECT DATE_FORMAT(date, '%Y/%m/%d'), total FROM premium_history WHERE user_id = '$holder' AND position=3 AND date BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
 $ok = mysqli_query($db, $check);
 $fetch_data = mysqli_fetch_array($ok);
      //today
      $date = date('Y/m/d');
      $select_u = "SELECT * FROM premium_history WHERE user_id='$holder' and date ='$date' and position =3";
      $done = mysqli_query($db, $select_u);
     $find_data = mysqli_fetch_array($done);
     $a= $find_data["total"];
$b = $fetch_data['total'];
$c = $run['total']; 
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
<td><?php echo  $find_data["total"]; ?></td>
<td><?php echo $fetch_data['total']; ?></td>
<td><?php echo $run['total']; ?></td>
</tr>
<?php 
         //total
    $total = "SELECT * FROM premium_history WHERE user_id='$holder' and position=4";
    $data = mysqli_query($db, $total);
    $run = mysqli_fetch_array($data);
       //last 30 days
       $check = "SELECT DATE_FORMAT(date, '%Y/%m/%d'), total FROM premium_history WHERE user_id = '$holder' AND position=4 AND date BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
       $ok = mysqli_query($db, $check);
       $fetch_data = mysqli_fetch_array($ok);
      //today
      $date = date('Y/m/d');
      $select_u = "SELECT * FROM premium_history WHERE user_id='$holder' and date ='$date' and position =4";
      $done = mysqli_query($db, $select_u);
     $find_data = mysqli_fetch_array($done);
     $a= $find_data["total"];
     $b = $fetch_data['total'];
     $c = $run['total']; 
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
<td><?php echo  $find_data["total"]; ?></td>
<td><?php echo $fetch_data['total']; ?></td>
<td><?php echo $run['total']; ?></td>
</tr>
<?php 
    //total
    $total = "SELECT * FROM premium_history WHERE user_id='$holder' and position=5";
    $data = mysqli_query($db, $total);
    $run = mysqli_fetch_array($data);
 //last 30 days
 $check = "SELECT DATE_FORMAT(date, '%Y/%m/%d'), total FROM premium_history WHERE user_id = '$holder' AND position=5 AND date BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
 $ok = mysqli_query($db, $check);
 $fetch_data = mysqli_fetch_array($ok);
      //today
      $date = date('Y/m/d');
      $select_u = "SELECT * FROM premium_history WHERE user_id='$holder' and date ='$date' and position =5";
      $done = mysqli_query($db, $select_u);
     $find_data = mysqli_fetch_array($done);
     $a= $find_data["total"];
     $b = $fetch_data['total'];
     $c = $run['total']; 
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
<td><?php echo  $find_data["total"]; ?></td>
<td><?php echo $fetch_data['total']; ?></td>
<td><?php echo $run['total']; ?></td>
</tr>
<?php 
         //total
    $total = "SELECT * FROM premium_history WHERE user_id='$holder' and position=6";
    $data = mysqli_query($db, $total);
    $run = mysqli_fetch_array($data);
      //last 30 days
 $check = "SELECT DATE_FORMAT(date, '%Y/%m/%d'), total FROM premium_history WHERE user_id = '$holder' AND position=6 AND date BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
 $ok = mysqli_query($db, $check);
 $fetch_data = mysqli_fetch_array($ok); 
      //today
      $date = date('Y/m/d');
      $select_u = "SELECT * FROM premium_history WHERE user_id='$holder' and date ='$date' and position =6";
      $done = mysqli_query($db, $select_u);
     $find_data = mysqli_fetch_array($done);
     $a= $find_data["total"];
     $b = $fetch_data['total'];
     $c = $run['total']; 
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
<td><?php echo  $find_data["total"]; ?></td>
<td><?php echo $fetch_data['total']; ?></td>
<td><?php echo $run['total']; ?></td>
</tr>
<?php 
       //total
       $total = "SELECT * FROM premium_history WHERE user_id='$holder' and position=7";
       $data = mysqli_query($db, $total);
       $run = mysqli_fetch_array($data);
         //last 30 days
    $check = "SELECT DATE_FORMAT(date, '%Y/%m/%d'), total FROM premium_history WHERE user_id = '$holder' AND position=7 AND date BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
    $ok = mysqli_query($db, $check);
    $fetch_data = mysqli_fetch_array($ok); 
         //today
         $date = date('Y/m/d');
         $select_u = "SELECT * FROM premium_history WHERE user_id='$holder' and date ='$date' and position =7";
         $done = mysqli_query($db, $select_u);
        $find_data = mysqli_fetch_array($done);
        $a= $find_data["total"];
        $b = $fetch_data['total'];
        $c = $run['total']; 
             class Lvl7 extends Lvl1{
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
            $obj7 = new Lvl7;
            $hold1 = $obj7->render();
            $hold2 = $obj7->cool();
            $hold3 = $obj7->suffer();
   ?>
   <tr>
   <td>Lvl 7</td>
   <td><?php echo  $find_data["total"]; ?></td>
   <td><?php echo $fetch_data['total']; ?></td>
   <td><?php echo $run['total']; ?></td>
   </tr>
   <?php
     //total
     $total = "SELECT * FROM premium_history WHERE user_id='$holder' and position=8";
     $data = mysqli_query($db, $total);
     $run = mysqli_fetch_array($data);
       //last 30 days
  $check = "SELECT DATE_FORMAT(date, '%Y/%m/%d'), total FROM premium_history WHERE user_id = '$holder' AND position=8 AND date BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
  $ok = mysqli_query($db, $check);
  $fetch_data = mysqli_fetch_array($ok); 
       //today
       $date = date('Y/m/d');
       $select_u = "SELECT * FROM premium_history WHERE user_id='$holder' and date ='$date' and position =8";
       $done = mysqli_query($db, $select_u);
      $find_data = mysqli_fetch_array($done);
      $a= $find_data["total"];
      $b = $fetch_data['total'];
      $c = $run['total']; 
           class Lvl8 extends Lvl1{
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
          $obj8 = new Lvl8;
          $out1 = $obj8->render();
          $out2 = $obj8->cool();
          $out3 = $obj8->suffer();
 ?>
 <tr>
 <td>Lvl 8</td>
 <td><?php echo  $find_data["total"]; ?></td>
 <td><?php echo $fetch_data['total']; ?></td>
 <td><?php echo $run['total']; ?></td>
 </tr>
 <?php
   //total
   $total = "SELECT * FROM premium_history WHERE user_id='$holder' and position=9";
   $data = mysqli_query($db, $total);
   $run = mysqli_fetch_array($data);
     //last 30 days
$check = "SELECT DATE_FORMAT(date, '%Y/%m/%d'), total FROM premium_history WHERE user_id = '$holder' AND position=9 AND date BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
$ok = mysqli_query($db, $check);
$fetch_data = mysqli_fetch_array($ok); 
     //today
     $date = date('Y/m/d');
     $select_u = "SELECT * FROM premium_history WHERE user_id='$holder' and date ='$date' and position =9";
     $done = mysqli_query($db, $select_u);
    $find_data = mysqli_fetch_array($done);
    $a= $find_data["total"];
    $b = $fetch_data['total'];
    $c = $run['total']; 
         class Lvl9 extends Lvl1{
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
        $obj9 = new Lvl9;
        $take1 = $obj9->render();
        $take2 = $obj9->cool();
        $take3 = $obj9->suffer();
?>
<tr>
<td>Lvl 9</td>
<td><?php echo  $find_data["total"]; ?></td>
<td><?php echo $fetch_data['total']; ?></td>
<td><?php echo $run['total']; ?></td>
</tr>
<?php
  //total
  $total = "SELECT * FROM premium_history WHERE user_id='$holder' and position=10";
  $data = mysqli_query($db, $total);
  $run = mysqli_fetch_array($data);
    //last 30 days
$check = "SELECT DATE_FORMAT(date, '%Y/%m/%d'), total FROM premium_history WHERE user_id = '$holder' AND position=10 AND date BETWEEN CURDATE() - INTERVAL 30 DAY AND CURDATE()";
$ok = mysqli_query($db, $check);
$fetch_data = mysqli_fetch_array($ok); 
    //today
    $date = date('Y/m/d');
    $select_u = "SELECT * FROM premium_history WHERE user_id='$holder' and date ='$date' and position =10";
    $done = mysqli_query($db, $select_u);
   $find_data = mysqli_fetch_array($done);
   $a= $find_data["total"];
   $b = $fetch_data['total'];
   $c = $run['total']; 
        class Lvl10 extends Lvl1{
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
       $obj10= new Lvl10;
       $took1 = $obj10->render();
       $took2 = $obj10->cool();
       $took3 = $obj10->suffer();
?>
<tr>
<td>Lvl 10</td>
<td><?php echo  $find_data["total"]; ?></td>
<td><?php echo $fetch_data['total']; ?></td>
<td><?php echo $run['total']; ?></td>
</tr>
<tr>
<td>Whole</td>
<td><?php echo $value1+$val1+$proper1+$echo1+$print1+$see1+$hold1+$out1+$take1+$took1; ?></td>
<td><?php echo $value2+$val2+$proper2+$echo2+$print2+$see2+$hold2+$out2+$take2+$took2 ?></td>
<td><?php echo $value3+$val3+$proper3+$echo3+$print3+$see3+$hold3+$out3+$take3+$took3; ?></td>
</tr>
 </table>
<?php
}
?>