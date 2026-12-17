<?php
require('../db.php');
function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
  }
$Crow = isset($_COOKIE['token']) ? $_COOKIE['token'] : '';
$store = test_input($Crow);
$sql = "SELECT * FROM user WHERE u_id='$store'";
$query = mysqli_query($db, $sql);
$high = mysqli_num_rows($query);
$full = mysqli_fetch_array($query);
$holder = $full['user_id'];
if($high<1 || !isset($_COOKIE['token'])){
  header("location: ../index.php");  
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dream Touch way - Vendor Registration</title>
    <link rel="preload" href="../Stylesheet/form.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<style>
.fix{
	display: none; /* Hidden by default */
  position: fixed; /* Stay in place */
  z-index: 1; /* Sit on top */
  left: 0;
  top: 0;
  width: 100%; /* Full width */
  height: 100%; /* Full height */
  overflow: auto; /* Enable scroll if needed */
  background-color: rgb(0,0,0); /* Fallback color */
  background-color: rgba(0,0,0,0.4); /* Black w/ opacity */
}
.content{
background-color: #fefefe;
margin: 40% auto; /* 15% from the top and centered */
padding: 20px;
border: 1px solid #888;
width: 80%; /* Could be more or less, depending on screen size */
}
</style>
</head>
<body>
<div class="fix">
<div class="content">
<span>Your vendor shop registration successful</span>
</div>
</div>
<form class="myForm" autocomplete="OF" enctype="multipart/form-data" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" method="POST">
<div class="container">
<span class="c" style="color: #ff5722"></span>
<h2 style="color: #3c3d3e;text-align: center;">Vendor Shop - Registration</h2>
<input type="hidden" name="id" value="<?php echo $store; ?>">
<input type="hidden" name="user_id" value="<?php echo $holder; ?>">
  <label for="">Shop Name</label>
  <input type="text"  name="shop_name" placeholder="Your Shop Name" required>
  <label for="">Shop Address</label>
  <input type="text"  name="addr" placeholder="Your Corrent Shop Address" required>
  <label for="">Discount %</label>
  <input type="text" name="discount" placeholder="Enter Discount" required>
  <label for="">Category</label>
  <select name="category" required>
							<option>Choose Category</option>
							<option>Pharmacy</option>
							<option>Mobile Accessories Shop</option>
							<option>Cosmetics</option>
							<option>Mobile Shop</option>
							<option>Grocery Shop</option>
							<option>Departmental Store</option>
							<option>Sweets Shop</option>
							<option>Crockeries Shop</option>
							<option>Furnitur Shop</option>
							<option>Electronics Shop</option>
							<option>Clothing Store</option>
							<option>Shoes Store</option>
							<option>Saloon</option>
							<option>Dry Food Shop</option>
							<option>Stationary Shop</option>
							<option>Library</option>
							<option>Computer Shop</option>
							<option>Computer Accessories</option>
							<option>Sunglass Shop</option>
							<option>Watch Shop</option>
                            <option>Super Shop</option>
							<option>Jewwelry Shop</option>
							<option>Gift Corner</option>
							<option>Sport Shop</option>
							<option>Motor Parts Shop</option>
							<option>Beauty Parlour</option>
							<option>Fast Food Shop</option>
							<option>Hotel & Restourent</option>
							<option>Tailor</option>
							<option>Travels </option>
							<option>Medical/Health Care</option>
							<option>Cooling Corner</option>
							<option>Kacha Bazar</option>
							<option>Fish Bazar</option>
							<option>Poultry Farm Shop</option>
							<option>Men Fasion</option>
							<option>Women Fasion</option>
							<option>Diagnostics Center</option>							
					     	<option>Other</option>
						</select>
                        <label for="district">District</label>
 <select name="district" id="district">
<?php
 $district = ["Barisal","Bhola","Patuakhali","Pirojpur","Bandarban","Brahmanbaria","Chandpur", "Chittagong", "Comilla", "Cox's Bazar","Khagrachhari","Feni","Lakshmipur","Noakhali","Rangamati ","Dhaka", "Faridpur", "Comilla", "Gazipur", "Gopalganj", "Kishoreganj", "Madaripur", "Narayanganj", "Tangai", "Bagerhat", "Jessore", "Khulna", "Satkhira", "Mymensingh", "Bogra", "Pabna", "Dinajpur", "Rangpur", "Sylhet"];
 $count = count($district);
 for($i = 0; $i<$count; $i++){
?>
<option><?php echo $district[$i]; ?></option>
<?php
 }
?>
 </select>
 <label for="upazila">Upazila</label>
 <select name="upazila" id="upazila">
<?php
 $upazila = ["Mirsarai","Anwara","Daganbhuiyan","Banshkhali","Fatikchhari","Rangunia","Feni Sadar", "Sonagazi", "Hathazari", "Karnaphuli","Parshuram","Chhagalnaiya"];
 $count = count($upazila);
 for($i = 0; $i<$count; $i++){
?>
<option><?php echo $upazila[$i]; ?></option>
<?php
 }
?>
 </select>
  <label for="">NID Front Page & Shop photo</label>
<input type="file" name="images[]" accept=".png, .jpg, .jpeg" multiple>
<input type="submit" class="registerbtn"  name="submit">
</div>
</form>  
<?php
if($_SERVER["REQUEST_METHOD"] == "POST"){
  $name = mysqli_real_escape_string($db, $_POST['shop_name']);
    $addr = mysqli_real_escape_string($db, $_POST['addr']);
    $discount = mysqli_real_escape_string($db, $_POST['discount']);
    $category = mysqli_real_escape_string($db, $_POST['category']);
    $district = ucwords(mysqli_real_escape_string($db, $_POST['district']));
    $upazila = ucwords(mysqli_real_escape_string($db, $_POST['upazila']));
    $images = $_FILES['images'];
    $id = $_POST['id'];
    $user_id = $_POST['user_id'];

//vendor mobile number
$wanted = "SELECT * FROM user WHERE u_id='$id'";
$change = mysqli_query($db, $wanted);
$wait = mysqli_fetch_array($change);
$mobile_num = $wait['phone'];


//file managing
//1st pic
$array = ['jpg', 'png', 'jpeg'];
foreach($images['name'] as $key => $value){
$file_name = $images['name'][$key];
$file_tmp = $images['tmp_name'][$key];
$file_size = $images['size'][$key];
$file_error = $images['error'][$key];
$separate = explode('.', $file_name);
$last = strtolower(end($separate));
if(!in_array($last, $array)){
?>
<script>
$(".c").html('Only png, jpg, and jpeg supported');
</script>
<?php
}else{
if($file_size>200000){
?>
<script>
$(".c").html('Maximum file size 200kb');
</script>
<?php
}else{
  if($file_error>0){
?>
<script>
$(".c").html('Error in file');
</script>
<?php
  }else{
	$sql = mysqli_query($db, "SELECT * FROM `vendor` WHERE id = $user_id");
    $fetch = mysqli_fetch_array($sql);
    $id = $fetch['inc'];
	$time = time();
	$random_number = rand();
//image resize
$percent = 0.5;
	$file=$_FILES['images']['tmp_name'][$key];
	list($width,$height)=getimagesize($file);
		$nwidth= $width*$percent;	
		$nheight= $height*$percent;
	$newimage=imagecreatetruecolor($nwidth,$nheight);
	if($_FILES['images']['type'][$key]=='image/jpeg'){
		$source=imagecreatefromjpeg($file);
		imagecopyresized($newimage,$source,0,0,0,0,$nwidth,$nheight,$width,$height);
		$f_name= $random_number.'.jpeg';
		imagejpeg($newimage,'../pictures/vendor/'.$f_name, 50);
	}elseif($_FILES['images']['type'][$key]=='image/png'){
		$source=imagecreatefrompng($file);
		$uwidth= $width*1;	
		$uheight= $height*1;
		imagecopyresized($newimage,$source,0,0,0,0,$uwidth,$uheight,$width,$height);
		$f_name= $random_number.'.png';
		imagepng($newimage,'../pictures/vendor/'.$f_name);
	}
//
	if(mysqli_num_rows($sql)<1){
		echo "not";
		$insert = "INSERT INTO vendor (id, phone_number, shop_name, shop_addr, discount, shop_category, district, upazila, images, unix) VALUES ($user_id, '$mobile_num','$name', '$addr', '$discount', '$category', '$district', '$upazila', '$f_name', $time)";
		$action = mysqli_query($db, $insert) or die('Not successful insert'); 
	  }else{
		echo "yes";
		$update = mysqli_query($db, "UPDATE `vendor` SET images = CONCAT(images, ' ', '$f_name') WHERE id = $user_id");
	  }
	if($insert == true){
?>
<script>
$('.fix').show();
setTimeout(() => {
window.location.href = '../index.php';	
}, 2000);
</script>
<?php
	}
  }
}
}
}
?>
<?php
}
mysqli_close($db);
?>
</body>
</html>