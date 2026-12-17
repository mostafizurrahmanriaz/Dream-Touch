<?php
session_start();
require('../db.php');
if(!isset($_SESSION['phone'])){
  header("location: ../home.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Registration</title>
    <link rel="stylesheet" href="../Stylesheet/form.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</head>
<body>
<?php
if(isset($_REQUEST['wrong'])){
    ?>
    <script>
var val = "<?php echo $_SESSION['wrong_msg']; ?>";
alert(val);
    </script>
    <?php
  
}
if(isset($_REQUEST['success'])){
    ?>
   <script>
       alert('Cheer! Your are a member of Dream Touch');
   </script>
    <?php
}
?>

<form action="signUp.php" method="POST">
<div class="container">
    <h1>Register Info</h1>
    <p>Please give some information.</p>
    <hr>
  <label for="fname">Full Name</label>
  <input type="text" id="" name="name" placeholder="Your Name" required>
  <label for="lname">Password</label>
  <input type="password" id="" name="pass1" placeholder="Password" required>

  <label for="lname">Confirm Password</label>
  <input type="password" id="lname" name="pass2" placeholder="Confirm Password" required>

  <label for="lname">Email</label>
  <input type="email" id="lname" name="email" placeholder="Email Address">

  <label for="lname">Reffer Id</label>
  <input type="number" id="lname" name="reffer" placeholder="Reffer Id" required>
  <button type="submit" name="signup" class="registerbtn">Submit</button>
</form>
</div>
<script>
 jQuery('.registerbtn').dblclick('click',function(e){
    e.preventDefault();
})
</script>
</body>
</html>