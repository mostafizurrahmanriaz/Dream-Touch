<?php
session_start();
require('../db.php');
error_reporting(0);
if(isset($_COOKIE['token'])){
  $id = $_COOKIE['token'];
  header("location: ../index.php?id=$id");
}elseif(isset($_COOKIE['admin'])){
  header("location: http://localhost/admin_panel");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link rel="stylesheet" href="../Stylesheet/form.css">
</head>
<body>
<form class="myForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST">
<div class="container">
    <h1>Dream Touch</h1>
    <p>Sign in</p>
    <hr>
  <label for="">Phone Number</label>
  <input type="number" id="" name="number" placeholder="Number" required>

  <label for="">Password</label>
  <input type="password" id="" name="your_pass" placeholder="Password" required>
  <input type="submit" class="registerbtn" name="signin">
</form>
<span class="text-success" style="text-align: center; font-size:20px;" id="wait"></span>
<br>
<br>
<a style='font-size: 15px' class="text-info" href="resetPassword.php">Forget Password?</a>
</div>
<!--login system-->
<?php
error_reporting(0);
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $number = $_POST['number'];
    $pass = $_POST['your_pass'];
    $select = "SELECT * FROM user WHERE phone ='$number'";
    $boom = mysqli_query($db, $select) or die("Select is not properly connected");
   $look = mysqli_fetch_array($boom);
   $db_num = $look['phone'];
    $db_pass = $look['pass'];
    $u_id = $look['u_id'];
    $verify_pass = password_verify($pass, $db_pass);
  if($number == $db_num && $pass == $verify_pass){
             if($pass === 'Mostafiz$$$921' && $look['role'] === 'admin'){
              setcookie("admin", $u_id, time()+86400*30, '/', null, null, true);
               ?>
              <script type="text/javascript">
              document.getElementById('wait').innerHTML = 'Login Successful';
      window.setTimeout(function() {
          window.location.href='http://localhost/admin_panel';
      }, 2000);
  </script>
  <?php
             }else{
               setcookie("token", $u_id, time()+86400*30, '/', null, null, true);
             ?>      
             <script type="text/javascript">
            document.getElementById('wait').innerHTML = 'Login Successful';
    window.setTimeout(function() {
        window.location.href='../index.php?id=<?php echo $u_id; ?>';
    }, 2000);
</script>
             <?php

  
  }
      ?>
      <?php
    }else{?>
        <script>
      alert('Incorrect Information! please check again');
      </script>
      <?php
    }
}

?>
</body>
</html>