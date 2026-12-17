<?php
//first, how money get customer
mysqli_query($db, "UPDATE `user_request` SET `give`= `give`+$execute, `status` = 'accept' WHERE `id`='$unique'");
 
//minus to the vendor account
$new_value =  "UPDATE `user` SET `stock`= `stock`-$execute WHERE `user_id`=$v_id";
$adjust = mysqli_query($db, $new_value);
$user_get = [$execute*50/100,  $execute*7/100, $execute*5/100, $execute*2/100, $execute*2/100, $execute*2/100,  $execute*2/100,  $execute*2/100,  $execute*2/100,  $execute*2/100, $execute*5/100, $execute*2/100, $execute*3/100];
$addition = $user_get[0]+ $user_get[1]+ $user_get[2]+ $user_get[3]+ $user_get[4]+ $user_get[5]+ $user_get[6]+ $user_get[7]+ $user_get[8]+$user_get[9]+$user_get[10]+$user_get[11]+$user_get[12];
$admin = $execute - $addition;

//Admin
mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$admin WHERE `user_id`='1000'");
//Street child & Religion 2%
mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[11] WHERE `user_id`='1002'");
//our
mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[12] WHERE `user_id`='999'");
//who do refferrel
$I = "SELECT * FROM user WHERE user_id=$v_id";
$know = mysqli_query($db, $I);
$that = mysqli_fetch_array($know);
$over = $that['sponsor_id'];

    mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[10] WHERE `user_id`='$over'");
    mysqli_query($db, "INSERT INTO reffer_discount (reffer_id, reffer_c, shop, source) VALUES ('$over', '$user_get[10]', '$v_id', 'Vendor Reffer Comission')");
//
//u1
mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[0] WHERE `user_id`='$user_id'");
mysqli_query($db, "INSERT INTO outlet_history (user_id, vendor, my_lvl, get, position) VALUES ('$user_id', '$v_id', '$user_id', '$user_get[0]', '1')");
mysqli_query($db, "UPDATE `outlet_history` SET `total`= `total`+$user_get[0] WHERE `user_id`='$user_id' and position = 1");
//u2
$select_u = "SELECT * FROM user WHERE user_id='$user_id'";
$done = mysqli_query($db, $select_u);
$find_data = mysqli_fetch_array($done);
$carry = $find_data['sponsor_id'];
if(!empty($carry)){
    mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[1] WHERE `user_id`='$carry'");
    mysqli_query($db, "INSERT INTO outlet_history (user_id, vendor, my_lvl, get, position) VALUES ('$carry', '$v_id', '$user_id', '$user_get[1]', '2')");
    mysqli_query($db, "UPDATE `outlet_history` SET `total`= `total`+$user_get[1] WHERE `user_id`='$carry' and position = 2");
}else{
    mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[1] WHERE `user_id`='1000'");
}


//u3
$new_selection = "SELECT * FROM user WHERE user_id = '$carry'";
$fire = mysqli_query($db, $new_selection) or die('Selection problem'); 
$finding = mysqli_fetch_array($fire);
$under = $finding['sponsor_id'];
$lol = "SELECT * FROM user WHERE user_id = '$under'";
$bool = mysqli_query($db, $lol) or die('Not connected');
$touch = mysqli_fetch_array($bool);
$dom = $touch['status'];
if(!empty($under) && $dom == 'Premium'){
    $get =  "UPDATE `user` SET `wallet`= `wallet`+$user_get[2] WHERE `user_id`='$under'";
    $weapon = mysqli_query($db, $get);
    mysqli_query($db, "INSERT INTO outlet_history (user_id, vendor, my_lvl, get, position) VALUES ('$under', '$v_id', '$user_id', '$user_get[2]', '3')");
    mysqli_query($db, "UPDATE `outlet_history` SET `total`= `total`+$user_get[2] WHERE `user_id`='$under' and position = 3");
}else{
   mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[2] WHERE `user_id`='1000'");
}

//u4
$third = "SELECT * FROM user WHERE user_id = '$under'";
$call = mysqli_query($db, $third) or die('Not connected'); 
$calling = mysqli_fetch_array($call);
$color = $calling['sponsor_id'];
$op = "SELECT * FROM user WHERE user_id = '$color'";
$key = mysqli_query($db, $op) or die('Not connected');
$box = mysqli_fetch_array($key);
$per = $box['status'];
if(!empty($color) && $per == 'Premium'){
    mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[3] WHERE `user_id`='$color'");
    mysqli_query($db, "INSERT INTO outlet_history (user_id, vendor, my_lvl, get, position) VALUES ('$color', '$v_id', '$user_id', '$user_get[3]', '4')");
    mysqli_query($db, "UPDATE `outlet_history` SET `total`= `total`+$user_get[3] WHERE `user_id`='$color' and position = 4");
   }else{
       mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[3] WHERE `user_id`='1000'"); }
//u5
$four = "SELECT * FROM user WHERE user_id = '$color'";
$add = mysqli_query($db, $four) or die('Not connected'); 
$far = mysqli_fetch_array($add);
$tree = $far['sponsor_id'];
$nirbason = "SELECT * FROM user WHERE user_id = '$tree'";
$agun = mysqli_query($db, $nirbason) or die('Not connected');
$nite = mysqli_fetch_array($agun);
$jabo = $nite['status'];
if(!empty($tree) && $jabo == 'Premium'){
    mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[4] WHERE `user_id`='$tree'");
    mysqli_query($db, "INSERT INTO outlet_history (user_id, vendor, my_lvl, get, position) VALUES ('$tree', '$v_id', '$user_id', '$user_get[4]', '5')");    
    mysqli_query($db, "UPDATE `outlet_history` SET `total`= `total`+$user_get[4] WHERE `user_id`='$tree' and position = 5");
   }else{
       mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[4] WHERE `user_id`='1000'"); }
//u6
$five = "SELECT * FROM user WHERE user_id = '$tree'";
$whole = mysqli_query($db, $five) or die('Not connected'); 
$db_check = mysqli_fetch_array($whole);
$big = $db_check['sponsor_id'];
$solid = "SELECT * FROM user WHERE user_id = '$big'";
$keya = mysqli_query($db, $solid) or die('Not connected');
$hote = mysqli_fetch_array($keya);
$legal = $hote['status'];
if(!empty($big) && $legal == 'Premium'){
    mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[5] WHERE `user_id`='$big'");
    mysqli_query($db, "INSERT INTO outlet_history (user_id, vendor, my_lvl, get, position) VALUES ('$big', '$v_id', '$user_id', '$user_get[5]', '6')");    
    mysqli_query($db, "UPDATE `outlet_history` SET `total`= `total`+$user_get[5] WHERE `user_id`='$big' and position = 6");
   }else{
       mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[5] WHERE `user_id`='1000'");    
}
      //u7
      $seven = "SELECT * FROM user WHERE user_id = '$big'";
      $p_s = mysqli_query($db, $seven) or die('Not connected');
      $good = mysqli_fetch_array($p_s);
      $valo = $good['sponsor_id'];
      $kalke = "SELECT * FROM user WHERE user_id = '$valo'";
      $player = mysqli_query($db, $kalke) or die('Not connected');
      $hit = mysqli_fetch_array($player);
      $intro = $hit['status'];
      if(!empty($valo) && $intro == 'Premium'){
       mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[6] WHERE `user_id`='$valo'");
       mysqli_query($db, "INSERT INTO outlet_history (user_id, vendor, my_lvl, get, position) VALUES ('$valo', '$v_id', '$user_id', '$user_get[6]', '7')");    
       mysqli_query($db, "UPDATE `outlet_history` SET `total`= `total`+$user_get[6] WHERE `user_id`='$valo' and position = 7");
      }else{
          mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[6] WHERE `user_id`='1000'");    
   }
   //u8
   $eight = "SELECT * FROM user WHERE user_id = '$valo'";
   $older = mysqli_query($db, $eight) or die('Not connected');
   $better = mysqli_fetch_array($older);
   $best = $better['sponsor_id'];
   $amr = "SELECT * FROM user WHERE user_id = '$best'";
   $black = mysqli_query($db, $amr) or die('Not connected');
   $role = mysqli_fetch_array($black);
   $football = $role['status'];
   if(!empty($best) && $football == 'Premium'){
       mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[7] WHERE `user_id`='$best'");
       mysqli_query($db, "INSERT INTO outlet_history (user_id, vendor, my_lvl, get, position) VALUES ('$best', '$v_id', '$user_id', '$user_get[7]', '8')");    
       mysqli_query($db, "UPDATE `outlet_history` SET `total`= `total`+$user_get[7] WHERE `user_id`='$best' and position = 8");
      }else{
          mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[7] WHERE `user_id`='1000'");    
   }
   //u9
   $nine = "SELECT * FROM user WHERE user_id = '$best'";
   $animal = mysqli_query($db, $nine) or die('Not connected');
   $dog = mysqli_fetch_array($animal);
   $cat = $dog['sponsor_id'];
   $tomar = "SELECT * FROM user WHERE user_id = '$cat'";
   $green = mysqli_query($db, $tomar) or die('Not connected');
   $apple = mysqli_fetch_array($green);
   $cricket = $apple['status'];
   if(!empty($cat) && $cricket == 'Premium'){
       mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[8] WHERE `user_id`='$cat'");
       mysqli_query($db, "INSERT INTO outlet_history (user_id, vendor, my_lvl, get, position) VALUES ('$cat', '$v_id', '$user_id', '$user_get[8]', '9')");    
       mysqli_query($db, "UPDATE `outlet_history` SET `total`= `total`+$user_get[8] WHERE `user_id`='$cat' and position = 9");
      }else{
          mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[8] WHERE `user_id`='1000'");    
   }
   //u10
   $ten = "SELECT * FROM user WHERE user_id = '$cat'";
   $deer = mysqli_query($db, $ten) or die('Not connected');
   $moon = mysqli_fetch_array($deer);
   $star = $moon['sponsor_id'];
   $there = "SELECT * FROM user WHERE user_id = '$star'";
   $pink = mysqli_query($db, $there) or die('Not connected');
   $mac = mysqli_fetch_array($pink);
   $basket = $mac['status'];
   if(!empty($star) && $basket == 'Premium'){
       mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[9] WHERE `user_id`='$star'");
       mysqli_query($db, "INSERT INTO outlet_history (user_id, vendor, my_lvl, get, position) VALUES ('$star', '$v_id', '$user_id', '$user_get[9]', '10')");    
       mysqli_query($db, "UPDATE `outlet_history` SET `total`= `total`+$user_get[9] WHERE `user_id`='$star' and position = 10");
      }else{
          mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$user_get[9] WHERE `user_id`='1000'");    
   }
?>