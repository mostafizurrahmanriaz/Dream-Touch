<?php
require("../db.php");
if(isset($_POST['id'])){
    $phone = $_POST['phone'];
    $amount = $_POST['amount'];
    $operator = mysqli_real_escape_string($db, $_POST['operator']);
    $type = mysqli_real_escape_string($db, $_POST['type']);
    $id = mysqli_real_escape_string($db, $_POST['id']);
  $token = mt_rand();
$check = strlen($phone);
$separate = str_split($phone);
$add = $separate[0].$separate[1].$separate[2];
    $selection = "SELECT * FROM user WHERE u_id='$id'";
    $act = mysqli_query($db, $selection);
    $holding = mysqli_fetch_array($act);
    $store_data = $holding['stock'];
    $store = $holding['user_id'];
    $whole = $holding['sponsor_id'];
      
//              $msg = "Amount:".$amount. "Number:".$phone;
// mail("mdziauddin.bablu1994@gmail.com","Topup",$msg);
                //cut from my balance
                mysqli_query($db, "UPDATE `user` SET `stock`= `stock`-$amount WHERE `user_id`='$store'");
                mysqli_query($db, "UPDATE `user` SET `stock`= `stock`-$amount WHERE `user_id`='1000'");
//distribution
$division = $amount*2.5/100;
$contain = [$division*60/100, $division*10/100, $division*5/100, $division*4/100, $division*2/100, $division*2/100, $division*1/100, $division*1/100, $division*1/100, $division*1/100, $division*2/100,$division*2/100];
$addition = $contain[0]+ $contain[1]+ $contain[2]+ $contain[3]+ $contain[4]+ $contain[5]+ $contain[6]+$contain[7]+$contain[8]+ $contain[9]+ $contain[10]+$contain[11];
$admin = $division - $addition;
  //admin
  mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, status, token) VALUES ('1000', '$store',  '$admin','Pending', '$token')");
  //Street child & Religion 2%
  mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, status, token) VALUES ('1002', '$store',  '$contain[10]','Pending', '$token')");
 //our
 mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, status, token) VALUES ('999', '$store',  '$contain[11]','Pending', '$token')");
//u1
   mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, position , status, token) VALUES ('$store', '$store',  '$contain[0]', '1','Pending', '$token')");
  mysqli_query($db, "UPDATE `recharge_report` SET `whole`= `whole`+$contain[0] WHERE `user_id`='$store' and position = 1");
   //u2
   $abc = "SELECT * FROM user WHERE user_id='$whole'";
   $letter = mysqli_query($db, $abc);
   $share = mysqli_fetch_array($letter);
   $bone = $share['status'];

   if(!empty($whole)){ 
   mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, position , status, token) VALUES ('$whole', '$store',  '$contain[1]', '2','Pending', '$token')");
   mysqli_query($db, "UPDATE `recharge_report` SET `whole`= `whole`+$contain[1] WHERE `user_id`='$whole' and position = 2");
   }else{
    mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, status, token) VALUES ('1000', '$store',  '$contain[1]','Pending', '$token')"); 
   }
   //u3
   $new_selection = "SELECT * FROM user WHERE user_id = '$whole'";
   $fire = mysqli_query($db, $new_selection) or die('Selection problem'); 
   $finding = mysqli_fetch_array($fire);
   $under = $finding['sponsor_id'];
   $z = "SELECT * FROM user WHERE user_id = '$under'";
$u = mysqli_query($db, $z) or die('Not connected');
$x = mysqli_fetch_array($u);
$ios = $x['status'];
if($ios =='Premium' && !empty($under)){
mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, position , status, token) VALUES ('$under', '$store',  '$contain[2]', '3','Pending', '$token')");
 mysqli_query($db, "UPDATE `recharge_report` SET `whole`= `whole`+$contain[2] WHERE `user_id`='$under' and position = 3");
   }else{
    mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, status, token) VALUES ('1000', '$store',  '$contain[2]','Pending', '$token')");   
   }
 //u4
 $third = "SELECT * FROM user WHERE user_id = '$under'";
 $call = mysqli_query($db, $third) or die('Not connected'); 
 $calling = mysqli_fetch_array($call);
 $over = $calling['sponsor_id'];
 
 $lol = "SELECT * FROM user WHERE user_id = '$over'";
 $bool = mysqli_query($db, $lol) or die('Not connected');
 $touch = mysqli_fetch_array($bool);
 $dom = $touch['status'];
 if($dom == 'Premium' && !empty($over)){
 mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, position , status, token) VALUES ('$over', '$store',  '$contain[3]', '4','Pending', '$token')");
 mysqli_query($db, "UPDATE `recharge_report` SET `whole`= `whole`+$contain[3] WHERE `user_id`='$over' and position = 4");
 }else{
  mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, status, token) VALUES ('1000', '$store',  '$contain[3]','Pending', '$token')"); 
}
 //u5
 
 $four = "SELECT * FROM user WHERE user_id = '$over'";
 $add = mysqli_query($db, $four) or die('Not connected'); 
 $far = mysqli_fetch_array($add);
 $tree = $far['sponsor_id'];
 $op = "SELECT * FROM user WHERE user_id = '$tree'";
 $key = mysqli_query($db, $op) or die('Not connected');
 $box = mysqli_fetch_array($key);
 $per = $box['status'];
 if($per == 'Premium' && !empty($tree)){
 mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, position , status, token) VALUES ('$tree', '$store',  '$contain[4]', '5','Pending', '$token')");
 mysqli_query($db, "UPDATE `recharge_report` SET `whole`= `whole`+$contain[4] WHERE `user_id`='$tree' and position = 5");
}else{
  mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, status, token) VALUES ('1000', '$store',  '$contain[4]','Pending', '$token')"); 
}


//u6
$five = "SELECT * FROM user WHERE user_id = '$tree'";
$whole = mysqli_query($db, $five) or die('Not connected'); 
$db_check = mysqli_fetch_array($whole);
$big = $db_check['sponsor_id'];
$nirbason = "SELECT * FROM user WHERE user_id = '$big'";
$agun = mysqli_query($db, $nirbason) or die('Not connected');
$nite = mysqli_fetch_array($agun);
$jabo = $nite['status'];
if($jabo == 'Premium' && !empty($big)){
mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, position , status, token) VALUES ('$big', '$store',  '$contain[5]', '6','Pending', '$token')");
mysqli_query($db, "UPDATE `recharge_report` SET `whole`= `whole`+$contain[5] WHERE `user_id`='$big' and position = 6");
}else{
  mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, status, token) VALUES ('1000', '$store',  '$contain[5]','Pending', '$token')"); 
}


//u7
$five = "SELECT * FROM user WHERE user_id = '$big'";
$whole = mysqli_query($db, $five) or die('Not connected'); 
$db_check = mysqli_fetch_array($whole);
$big = $db_check['sponsor_id'];
$nirbason = "SELECT * FROM user WHERE user_id = '$big'";
$agun = mysqli_query($db, $nirbason) or die('Not connected');
$nite = mysqli_fetch_array($agun);
$jabo = $nite['status'];
if($jabo == 'Premium' && !empty($big)){
mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, position , status, token) VALUES ('$big', '$store',  '$contain[6]', '7','Pending', '$token')");
mysqli_query($db, "UPDATE `recharge_report` SET `whole`= `whole`+$contain[6] WHERE `user_id`='$big' and position = 7");
}else{
  mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, status, token) VALUES ('1000', '$store',  '$contain[6]','Pending', '$token')"); 
}

//u8
$five = "SELECT * FROM user WHERE user_id = '$big'";
$whole = mysqli_query($db, $five) or die('Not connected'); 
$db_check = mysqli_fetch_array($whole);
$big = $db_check['sponsor_id'];
$nirbason = "SELECT * FROM user WHERE user_id = '$big'";
$agun = mysqli_query($db, $nirbason) or die('Not connected');
$nite = mysqli_fetch_array($agun);
$jabo = $nite['status'];
if($jabo == 'Premium' && !empty($big)){
mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, position , status, token) VALUES ('$big', '$store',  '$contain[7]', '8','Pending', '$token')");
mysqli_query($db, "UPDATE `recharge_report` SET `whole`= `whole`+$contain[7] WHERE `user_id`='$big' and position = 8");
}else{
  mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, status, token) VALUES ('1000', '$store',  '$contain[7]','Pending', '$token')"); 
}


//u9
$five = "SELECT * FROM user WHERE user_id = '$big'";
$whole = mysqli_query($db, $five) or die('Not connected'); 
$db_check = mysqli_fetch_array($whole);
$big = $db_check['sponsor_id'];
$nirbason = "SELECT * FROM user WHERE user_id = '$big'";
$agun = mysqli_query($db, $nirbason) or die('Not connected');
$nite = mysqli_fetch_array($agun);
$jabo = $nite['status'];
if($jabo == 'Premium' && !empty($big)){
mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, position , status, token) VALUES ('$big', '$store',  '$contain[8]', '9','Pending', '$token')");
mysqli_query($db, "UPDATE `recharge_report` SET `whole`= `whole`+$contain[8] WHERE `user_id`='$big' and position = 9");
}else{
  mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, status, token) VALUES ('1000', '$store',  '$contain[8]','Pending', '$token')"); 
}


//u10
$five = "SELECT * FROM user WHERE user_id = '$big'";
$whole = mysqli_query($db, $five) or die('Not connected'); 
$db_check = mysqli_fetch_array($whole);
$big = $db_check['sponsor_id'];
$nirbason = "SELECT * FROM user WHERE user_id = '$big'";
$agun = mysqli_query($db, $nirbason) or die('Not connected');
$nite = mysqli_fetch_array($agun);
$jabo = $nite['status'];
if($jabo == 'Premium' && !empty($big)){
mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, position , status, token) VALUES ('$big', '$store',  '$contain[9]', '10','Pending', '$token')");
mysqli_query($db, "UPDATE `recharge_report` SET `whole`= `whole`+$contain[9] WHERE `user_id`='$big' and position = 10");
}else{
  mysqli_query($db, "INSERT INTO recharge_report (user_id, how_to, got, status, token) VALUES ('1000', '$store',  '$contain[9]','Pending', '$token')"); 
}
$Unix = time();
  $insert = "INSERT INTO recharge (phone, amount, sim, type, user_id, status, token, unix) VALUES ('$phone', '$amount', '$operator', '$type', '$store', 'Pending', '$token', $Unix)";
  $action = mysqli_query($db, $insert) or die('Not successful insert'); 
  mysqli_query($db, "UPDATE `user` SET `stock`= `stock`-$amount WHERE `user_id`='$id'"); 
echo 'success';
?>
<?php
 mysqli_close($db);
}
?>