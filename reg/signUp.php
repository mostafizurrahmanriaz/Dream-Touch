<?php
session_start();
?>
<?php
require('../db.php');
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = mysqli_real_escape_string($GLOBALS['db'], $data);
    return $data;
  }
if(isset($_POST['signup'])){
    $name = test_input($_POST['name']);
    $email = test_input($_POST['email']);
    $pass1 = test_input( $_POST['pass1']);
    $pass2 = test_input( $_POST['pass2']);
    $reffer = test_input($_POST['reffer']);
    $randomNumber = mt_rand(0,1000);
    $phone = $_SESSION['phone'];
    $hash = password_hash($randomNumber, PASSWORD_BCRYPT);
    $pass1_hash = password_hash($pass1, PASSWORD_BCRYPT);
    $pass2_hash = password_hash($pass2, PASSWORD_BCRYPT);

    $doing = mysqli_query($db, "SELECT * FROM user WHERE email = '$email'");
$saw = mysqli_num_rows($doing);     
        if($pass1 !== $pass2){
            $_SESSION['wrong_msg'] = 'Password not match';
            header("location: registration.php?wrong");            
        }else{
                $select = "SELECT * FROM user WHERE user_id='$reffer'";
                $fire = mysqli_query($db, $select);
                $fetch = mysqli_fetch_array($fire);       
                $store = $fetch['user_id'];                                 
                    if($store !== $reffer){
                $_SESSION['wrong_msg'] = 'Invalid reffer id';
                      header("location: registration.php?wrong");                          
             }else{
                if(!preg_match("/^[a-zA-Z-' ]*$/",$name)){
                    $_SESSION['wrong_msg'] = 'Only letter allow';
                    header("location: registration.php?wrong"); 
                    }else{
                        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            $_SESSION['wrong_msg'] = 'Invalid email format';
                            header("location: registration.php?wrong");
                          }else{                        
                                  if(!empty($email) && $saw>0){
                                    $_SESSION['wrong_msg'] = 'This email is exits';
                                    header("location: registration.php?wrong");
                                  }else{    
                                    $second = "SELECT * FROM user WHERE phone='$phone'";
                                    $fox = mysqli_query($db, $second);
                                    $them = mysqli_num_rows($fox);                       
                                   if($them>0){
                                    $_SESSION['wrong_msg'] = 'This number is exits';
                                    header("location: registration.php?wrong");
                      
  }else{
   //1st to user db
   $insert = "INSERT INTO user (name, email, pass, phone, u_id, sponsor_id, status) VALUES ('$name', '$email', '$pass1_hash', '$phone', '$hash', '$reffer', 'Basic')";
   $action = mysqli_query($db, $insert) or die('Not successful insert'); 
if($action == true){
//Total reffer
$new =  "UPDATE `user` SET `total_reffer`= `total_reffer`+1 WHERE `user_id`='$reffer'";
$work = mysqli_query($db, $new);
//
//1st lvl basic
$n_value =  "UPDATE `generation_report` SET `1st_l_b`= `1st_l_b`+1 WHERE `user_id`='$reffer'";
$do = mysqli_query($db, $n_value);
//
//2nd lvl basic
$new_selection = "SELECT * FROM generation_report WHERE user_id = '$reffer'";
$fire = mysqli_query($db, $new_selection) or die('Selection problem'); 
$finding = mysqli_fetch_array($fire);
$under = $finding['sponsor_id'];
$get =  "UPDATE `generation_report` SET `2nd_l_b`= `2nd_l_b`+1 WHERE `user_id`='$under'";
$weapon = mysqli_query($db, $get);
//
//3rd lvl basic
$third = "SELECT * FROM generation_report WHERE user_id = '$under'";
$call = mysqli_query($db, $third) or die('Not connected'); 
$calling = mysqli_fetch_array($call);
$over = $calling['sponsor_id'];
mysqli_query($db, "UPDATE `generation_report` SET `3rd_l_b`= `3rd_l_b`+1 WHERE `user_id`='$over'");
//
//4 lvl basic
$four = "SELECT * FROM generation_report WHERE user_id = '$over'";
$add = mysqli_query($db, $four) or die('Not connected'); 
$far = mysqli_fetch_array($add);
$tree = $far['sponsor_id'];
mysqli_query($db, "UPDATE `generation_report` SET `four_l_b`= `four_l_b`+1 WHERE `user_id`='$tree'");

//5 lvl basic
$five = "SELECT * FROM generation_report WHERE user_id = '$tree'";
$whole = mysqli_query($db, $five) or die('Not connected'); 
$db_check = mysqli_fetch_array($whole);
$big = $db_check['sponsor_id'];
mysqli_query($db, "UPDATE `generation_report` SET `five_l_b`= `five_l_b`+1 WHERE `user_id`='$big'");
//6 lvl basic
$six = "SELECT * FROM generation_report WHERE user_id = '$big'";
$target = mysqli_query($db, $six) or die('Not connected'); 
$get = mysqli_fetch_array($target);
$got = $get['sponsor_id'];
mysqli_query($db, "UPDATE `generation_report` SET `six_l_b`= `six_l_b`+1 WHERE `user_id`='$got'");
//7 lvl basic
$seven = "SELECT * FROM generation_report WHERE user_id = '$got'";
$tool = mysqli_query($db, $seven) or die('Not connected'); 
$white = mysqli_fetch_array($tool);
$local = $white['sponsor_id'];
mysqli_query($db, "UPDATE `generation_report` SET `seven_l_b`= `seven_l_b`+1 WHERE `user_id`='$local'");
//
//8 lvl basic
$eight = "SELECT * FROM generation_report WHERE user_id = '$local'";
$red = mysqli_query($db, $eight) or die('Not connected'); 
$blue = mysqli_fetch_array($red);
$bd = $blue['sponsor_id'];
mysqli_query($db, "UPDATE `generation_report` SET `eight_l_b`= `eight_l_b`+1 WHERE `user_id`='$bd'");
//9 lvl basic
$nine = "SELECT * FROM generation_report WHERE user_id = '$bd'";
$timer = mysqli_query($db, $nine) or die('Not connected'); 
$boss = mysqli_fetch_array($timer);
$me = $boss['sponsor_id'];
mysqli_query($db, "UPDATE `generation_report` SET `nine_l_b`= `nine_l_b`+1 WHERE `user_id`='$me'");
//10 lvl basic
$ten = "SELECT * FROM generation_report WHERE user_id = '$me'";
$who = mysqli_query($db, $ten) or die('Not connected'); 
$what = mysqli_fetch_array($who);
$doller = $what['sponsor_id'];
mysqli_query($db, "UPDATE `generation_report` SET `ten_l_b`= `ten_l_b`+1 WHERE `user_id`='$doller'");
//finish    
}                          
            //2nd to generation_report db
            $camp = "SELECT * FROM user WHERE phone='$phone'";
$book = mysqli_query($db, $camp);
$jump = mysqli_fetch_array($book);
$exit = $jump['user_id'];

            $insert2 = "INSERT INTO generation_report (user_id, sponsor_id) VALUES ('$exit', '$reffer')";
            $happy = mysqli_query($db, $insert2) or die('Not successful insert'); 
            unset($_SESSION['phone']);
            unset($_SESSION['random']);
           header("location: signIn.php?success");  
           exit;
             }
            }
        }
    }
 }  
}  
}  
mysqli_close($db);
?> 





