<?php
require('../db.php');
if(isset($_POST['user'])){
    $room = $_POST['user'];
    $premium = 500;
    $contain = [$premium*25/100, $premium*10/100, $premium*7/100, $premium*4/100, $premium*2/100,$premium*1/100,$premium*1/100, $premium*1/100, $premium*1/100,$premium*1/100,$premium*2/100, $premium*5/100];
    $addition = $contain[0]+ $contain[1]+ $contain[2]+ $contain[3]+ $contain[4]+ $contain[5]+ $contain[6]+ $contain[7]+ $contain[8]+$contain[9]+ $contain[10]+$contain[11];
    $admin = $premium - $addition;
    $select= "SELECT * FROM user WHERE user_id = '$room'";
    $boom = mysqli_query($db, $select) or die('Not connected'); 
    $fetch = mysqli_fetch_array($boom);
    $stock = $fetch['stock'];
    $my_over = $fetch['sponsor_id'];
    $minus = $stock-$premium;
        $date = date('Y/m/d');
        $time = date('h:i:sa');
        $new =  "UPDATE `user` SET `stock`= '$minus', `status` = 'Premium' WHERE `user_id`='$room'";
        $work = mysqli_query($db, $new);
//our 
mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[11] WHERE `user_id`='999'");
//Street child & Religion 2%
mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[10] WHERE `user_id`='1002'");
//admin
mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$admin WHERE `user_id`='1000'");
//1st lvl premium
$s = "SELECT * FROM user WHERE user_id = '$my_over'";
$booyah = mysqli_query($db, $s) or die('Not connected');
$keep = mysqli_fetch_array($booyah);
$turu = $keep['status'];
    $n_value =  "UPDATE `generation_report` SET `1st_l_p`= `1st_l_p`+1 WHERE `user_id`='$my_over'";
        $do = mysqli_query($db, $n_value);
        mysqli_query($db, "UPDATE `generation_report` SET `1st_l_b`= `1st_l_b`-1 WHERE `user_id`='$my_over'");
mysqli_query($db, "INSERT INTO premium_history (user_id, get, position, who) VALUES ('$my_over', '$contain[0]', 1, '$room')");
mysqli_query($db, "UPDATE `premium_history` SET `total`= `total`+$contain[0] WHERE `user_id`='$my_over' AND position=1"); 
mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[0] WHERE `user_id`='$my_over'");        
//2nd lvl premium
   $s = "SELECT * FROM user WHERE user_id = '$my_over'";
$booyah = mysqli_query($db, $s) or die('Not connected');
$keep = mysqli_fetch_array($booyah);
$take_over = $keep['sponsor_id'];
$z = "SELECT * FROM user WHERE user_id = '$take_over'";
$u = mysqli_query($db, $z) or die('Not connected');
$x = mysqli_fetch_array($u);
$ios = $x['status'];
   mysqli_query($db, "UPDATE `generation_report` SET `2nd_l_p`= `2nd_l_p`+1 WHERE `user_id`='$take_over'");
   mysqli_query($db, "UPDATE `generation_report` SET `2nd_l_b`= `2nd_l_b`-1 WHERE `user_id`='$take_over'");
   if($ios == 'Premium' && !empty($take_over)){
   mysqli_query($db, "INSERT INTO premium_history (user_id, get, position, who) VALUES ('$take_over', '$contain[1]', 2, '$room')");
   mysqli_query($db, "UPDATE `premium_history` SET `total`= `total`+$contain[1] WHERE `user_id`='$take_over' AND position=2"); 
   mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[1] WHERE `user_id`='$take_over'");         
   }else{
    mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[1] WHERE `user_id`='1000'");    
   }
   //3rd lvl premium
$three = "SELECT * FROM user WHERE user_id = '$take_over'";
$somthing = mysqli_query($db, $three) or die('Not connected');
$keeping = mysqli_fetch_array($somthing);
$got_us = $keeping['sponsor_id'];

$lol = "SELECT * FROM user WHERE user_id = '$got_us'";
$bool = mysqli_query($db, $lol) or die('Not connected');
$touch = mysqli_fetch_array($bool);
$dom = $touch['status'];
mysqli_query($db, "UPDATE `generation_report` SET `3rd_l_p`= `3rd_l_p`+1 WHERE `user_id`='$got_us'");
mysqli_query($db, "UPDATE `generation_report` SET `3rd_l_b`= `3rd_l_b`-1 WHERE `user_id`='$got_us'");
if($dom == 'Premium' && !empty($got_us)){
mysqli_query($db, "INSERT INTO premium_history (user_id, get, position, who) VALUES ('$got_us', '$contain[2]', 3, '$room')");
mysqli_query($db, "UPDATE `premium_history` SET `total`= `total`+$contain[2] WHERE `user_id`='$got_us' AND position=3");        
mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[2] WHERE `user_id`='$got_us'");  
}else{
mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[2] WHERE `user_id`='1000'");  
}
//4 lvl premium
       $four = "SELECT * FROM user WHERE user_id = '$got_us'";
       $a_four = mysqli_query($db, $four) or die('Not connected');
       $taken = mysqli_fetch_array($a_four);
       $send_a = $taken['sponsor_id'];
       $op = "SELECT * FROM user WHERE user_id = '$send_a'";
       $key = mysqli_query($db, $op) or die('Not connected');
       $box = mysqli_fetch_array($key);
       $per = $box['status'];
       mysqli_query($db, "UPDATE `generation_report` SET `four_l_p`= `four_l_p`+1 WHERE `user_id`='$send_a'");
       mysqli_query($db, "UPDATE `generation_report` SET `four_l_b`= `four_l_b`-1 WHERE `user_id`='$send_a'");
       if($per == 'Premium' && !empty($send_a)){
       mysqli_query($db, "INSERT INTO premium_history (user_id, get, position, who) VALUES ('$send_a', '$contain[3]', 4, '$room')");
       mysqli_query($db, "UPDATE `premium_history` SET `total`= `total`+$contain[3] WHERE `user_id`='$send_a' AND position=4");        
       mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[3] WHERE `user_id`='$send_a'");  
      }else{
        mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[3] WHERE `user_id`='1000'");  
      }
       //5 lvl premium
         $five = "SELECT * FROM user WHERE user_id = '$send_a'";
         $a_five = mysqli_query($db, $five) or die('Not connected');
         $took = mysqli_fetch_array($a_five);
         $another = $took['sponsor_id'];
         $nirbason = "SELECT * FROM user WHERE user_id = '$another'";
         $agun = mysqli_query($db, $nirbason) or die('Not connected');
         $nite = mysqli_fetch_array($agun);
         $jabo = $nite['status'];
         mysqli_query($db, "UPDATE `generation_report` SET `five_l_p`= `five_l_p`+1 WHERE `user_id`='$another'");
         mysqli_query($db, "UPDATE `generation_report` SET `five_l_b`= `five_l_b`-1 WHERE `user_id`='$another'");
         if($jabo == 'Premium' && !empty($another)){
         mysqli_query($db, "INSERT INTO premium_history (user_id, get, position, who) VALUES ('$another', '$contain[4]', 5, '$room')");
         mysqli_query($db, "UPDATE `premium_history` SET `total`= `total`+$contain[4] WHERE `user_id`='$another' AND position=5");           
         mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[4] WHERE `user_id`='$another'");  
        }else{
          mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[4] WHERE `user_id`='1000'");  
        }
         //6 lvl premium
         $six = "SELECT * FROM user WHERE user_id = '$another'";
         $a_six = mysqli_query($db, $six) or die('Not connected');
         $claim = mysqli_fetch_array($a_six);
         $go = $claim['sponsor_id'];
         $solid = "SELECT * FROM user WHERE user_id = '$go'";
         $keya = mysqli_query($db, $solid) or die('Not connected');
         $hote = mysqli_fetch_array($keya);
         $legal = $hote['status'];
         mysqli_query($db, "UPDATE `generation_report` SET `six_l_p`= `six_l_p`+1 WHERE `user_id`='$go'");
         mysqli_query($db, "UPDATE `generation_report` SET `six_l_b`= `six_l_b`-1 WHERE `user_id`='$go'");
         if($legal == 'Premium' && !empty($go)){
         mysqli_query($db, "INSERT INTO premium_history (user_id, get, position, who) VALUES ('$go', '$contain[5]', 6, '$room')");
         mysqli_query($db, "UPDATE `premium_history` SET `total`= `total`+$contain[5] WHERE `user_id`='$go' AND position=6");        
         mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[5] WHERE `user_id`='$go'");  
        }else{
          mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[5] WHERE `user_id`='1000'");  

        }
             //7 lvl premium
             $seven = "SELECT * FROM user WHERE user_id = '$go'";
             $p_s = mysqli_query($db, $seven) or die('Not connected');
             $good = mysqli_fetch_array($p_s);
             $valo = $good['sponsor_id'];
             $kalke = "SELECT * FROM user WHERE user_id = '$valo'";
             $player = mysqli_query($db, $kalke) or die('Not connected');
             $hit = mysqli_fetch_array($player);
             $intro = $hit['status'];
             mysqli_query($db, "UPDATE `generation_report` SET `seven_l_p`= `seven_l_p`+1 WHERE `user_id`='$valo'");
             mysqli_query($db, "UPDATE `generation_report` SET `seven_l_b`= `seven_l_b`-1 WHERE `user_id`='$valo'");
             if($intro == 'Premium' && !empty($valo)){
             mysqli_query($db, "INSERT INTO premium_history (user_id, get, position, who) VALUES ('$valo', '$contain[6]', 7, '$room')");
             mysqli_query($db, "UPDATE `premium_history` SET `total`= `total`+$contain[6] WHERE `user_id`='$valo' AND position=7");        
             mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[6] WHERE `user_id`='$valo'");  
            }else{
              mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[6] WHERE `user_id`='1000'");  

            }
               //8 lvl premium
               $eight = "SELECT * FROM user WHERE user_id = '$valo'";
               $older = mysqli_query($db, $eight) or die('Not connected');
               $better = mysqli_fetch_array($older);
               $best = $better['sponsor_id'];
               $amr = "SELECT * FROM user WHERE user_id = '$best'";
               $black = mysqli_query($db, $amr) or die('Not connected');
               $role = mysqli_fetch_array($black);
               $football = $role['status'];
               mysqli_query($db, "UPDATE `generation_report` SET `eight_l_p`= `eight_l_p`+1 WHERE `user_id`='$best'");
               mysqli_query($db, "UPDATE `generation_report` SET `eight_l_b`= `eight_l_b`-1 WHERE `user_id`='$best'");
               if($football == 'Premium' && !empty($best)){
               mysqli_query($db, "INSERT INTO premium_history (user_id, get, position, who) VALUES ('$best', '$contain[7]', 8, '$room')");
               mysqli_query($db, "UPDATE `premium_history` SET `total`= `total`+$contain[7] WHERE `user_id`='$best' AND position=8");        
               mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[7] WHERE `user_id`='$best'");  
              }else{
                mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[7] WHERE `user_id`='1000'");  
  
              }
                  //9 lvl premium
                  $nine = "SELECT * FROM user WHERE user_id = '$best'";
                  $animal = mysqli_query($db, $nine) or die('Not connected');
                  $dog = mysqli_fetch_array($animal);
                  $cat = $dog['sponsor_id'];
                  $tomar = "SELECT * FROM user WHERE user_id = '$cat'";
                  $green = mysqli_query($db, $tomar) or die('Not connected');
                  $apple = mysqli_fetch_array($green);
                  $cricket = $apple['status'];
                  mysqli_query($db, "UPDATE `generation_report` SET `nine_l_p`= `nine_l_p`+1 WHERE `user_id`='$cat'");
                  mysqli_query($db, "UPDATE `generation_report` SET `nine_l_b`= `nine_l_b`-1 WHERE `user_id`='$cat'");
                  if($cricket == 'Premium' && !empty($cat)){
                  mysqli_query($db, "INSERT INTO premium_history (user_id, get, position, who) VALUES ('$cat', '$contain[8]', 9, '$room')");
                  mysqli_query($db, "UPDATE `premium_history` SET `total`= `total`+$contain[8] WHERE `user_id`='$cat' AND position=9");        
                  mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[8] WHERE `user_id`='$cat'");  
                 }else{
                   mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[8] WHERE `user_id`='1000'");  
     
                 }
                               //10 lvl premium
                               $ten = "SELECT * FROM user WHERE user_id = '$cat'";
                               $deer = mysqli_query($db, $ten) or die('Not connected');
                               $moon = mysqli_fetch_array($deer);
                               $star = $moon['sponsor_id'];
                               $there = "SELECT * FROM user WHERE user_id = '$star'";
                               $pink = mysqli_query($db, $there) or die('Not connected');
                               $mac = mysqli_fetch_array($pink);
                               $basket = $mac['status'];
                               mysqli_query($db, "UPDATE `generation_report` SET `ten_l_p`= `ten_l_p`+1 WHERE `user_id`='$star'");
                               mysqli_query($db, "UPDATE `generation_report` SET `ten_l_b`= `ten_l_b`-1 WHERE `user_id`='$star'");
                               if($basket == 'Premium' && !empty($star)){
                               mysqli_query($db, "INSERT INTO premium_history (user_id, get, position, who) VALUES ('$star', '$contain[9]', 10, '$room')");
                               mysqli_query($db, "UPDATE `premium_history` SET `total`= `total`+$contain[9] WHERE `user_id`='$star' AND position=10");        
                               mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[9] WHERE `user_id`='$star'");  
                              }else{
                                mysqli_query($db, "UPDATE `user` SET `wallet`= `wallet`+$contain[9] WHERE `user_id`='1000'");  
                  
                              }
            echo 200;
}
?>