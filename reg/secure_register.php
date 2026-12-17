<?php 
session_start();
require('../db.php');
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="../Stylesheet/form.css">
</head>
<body>

<form class="myForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method='GET'>
  <div class="container">
    <h1>Register</h1>
    <p>Please give your phone number for joining.</p>
    <hr>

    <label for="email"><b>Number</b></label>
    <input type="number" placeholder="Phone number" name="number" id="number" required>
    <button type="submit" name="phone" id="next" class="registerbtn">NEXT</button>
</form>
</div>
<?php 
function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  $data = mysqli_real_escape_string($GLOBALS['db'], $data);
  $data = urldecode($data);
  return $data;
}
if(isset($_GET['phone'])){
  $number = test_input($_GET['number']);
  $second = "SELECT * FROM user WHERE phone='$number'";
  $fox = mysqli_query($db, $second);
  $them = mysqli_num_rows($fox);
$check = strlen($number);
 if($them>0){
          ?>
          <script>
          alert('This number already register');
          </script>
                 <?php  
      }else{  
if($check !=11){
  ?>
  <script>
  alert('Phone number must be 11 digit');
  </script>
         <?php  
}else{
 $token = mt_rand(1000, 9000);
 $_SESSION['random'] = $token;
 $_SESSION['time'] = time();
 $_SESSION['phone'] = $number;
?>
  <?php
 //otp send
// $url = "http://66.45.237.70/api.php";
// $number = $number;
// $text = "Dream Touch";
// $data = array(
//     'username' => "Dream2021",
//     'password' => "Zia@@@143",
//     'number' => $number,
//     'message' => "$token is your Dream Touch verification code."
// );

// $ch = curl_init(); // Initialize cURL
// curl_setopt($ch, CURLOPT_URL, $url);
// curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// $smsresult = curl_exec($ch);
//exit;
header("location: otp.php");
}
      }
  }
?>

</body>
</html>
