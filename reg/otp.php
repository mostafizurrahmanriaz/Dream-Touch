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

<form class="myForm" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST">
  <div class="container">
    <h1>Verification</h1>
    <p>Check your phone message indox. We send 4 digit code to your phone.</p>
    <hr>

    <label for="email"><b>Code</b></label>
    <input type="number" placeholder="4 digit code" name="code" required>
    <button type="submit" class="registerbtn">NEXT</button>
</form>
<a href="secure_register.php">Try again</a>
</div>
<?php 
echo $_SESSION['random'];
function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
if($_SERVER['REQUEST_METHOD']=="POST"){
  $code = test_input($_POST['code']);
  $save = $_SESSION['random'];
  if($code == $save){
      ?>
  <script>
 window.location.href='registration.php';
  </script>
      <?php
  }else{
      ?>
      <script>
      alert('Not Math');
      </script>
          <?php   
  }
  exit();

}
if(isset($_SESSION['time'])){
  if(time()-$_SESSION['time']>300){
   unset($_SESSION['random']);
   unset($_SESSION['time']);
  }
}
?>
</body>
</html>
