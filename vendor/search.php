<select style="width: 48%;" name="upazila" id="upazila" onchange="vendor_upazila(this)"></select>
<script>
function v_district(data){
var district = $(data).val();
sessionStorage.setItem("vendor-district", district);
if(district == 'Chittagong'){
$("#vendor_request_container #upazila").html("<?php $Chittagong = ['Choose Upazila','Mirsarai', 'Anwara', 'Banshkhali', 'Boalkhali', 'Chandanaish', 'Fatikchhari', 'Hathazari']; $count = count($Chittagong); for($i = 0; $i<$count; $i++){ ?><option><?php echo $Chittagong[$i]; ?></option> <?php } ?>");
}else if(district == 'Feni'){
$("#vendor_request_container #upazila").html("<?php $upazila = ['Choose Upazila','Feni Sadar', 'Daganbhuiyan', 'Chhagalnaiya', 'Sonagazi', 'Parshuram', 'Fulgazi']; $count = count($upazila); for($i = 0; $i<$count; $i++){ ?><option><?php echo $upazila[$i]; ?></option> <?php } ?>");
}else if(district == 'Barisal'){
$("#vendor_request_container #upazila").html("<?php $upazila = ['Choose Upazila','Agailjhara', 'Babuganj', 'Hizla', 'Wazirpur', 'Mehendiganj']; $count = count($upazila); for($i = 0; $i<$count; $i++){ ?><option><?php echo $upazila[$i]; ?></option> <?php } ?>");
}else if(district == 'Dhaka'){
$("#vendor_request_container #upazila").html("<?php $upazila = ['Choose Upazila','Dhamrai', 'Dohar', 'Keraniganj', 'Nawabganj', 'Savar', 'Demra']; $count = count($upazila); for($i = 0; $i<$count; $i++){ ?><option><?php echo $upazila[$i]; ?></option> <?php } ?>");
}else if(district == 'Noakhali'){
$("#vendor_request_container #upazila").html("<?php $upazila = ['Choose Upazila','Senbagh', 'Begumganj', 'Chatkhil', 'Companiganj', 'Sonaimuri']; $count = count($upazila); for($i = 0; $i<$count; $i++){ ?><option><?php echo $upazila[$i]; ?></option> <?php } ?>");
}
}
function vendor_upazila(data){
$(document).ajaxStart(function(){
$(".load_time").show();
});
var x = $(data).val();
var y = sessionStorage.getItem("vendor-district");
$.post('vendor/ajax.php',{
district : y,
upazila: x
}, function (data, success) {
$(".v-shop-d-container").html(data);
  });
$(document).ajaxComplete(function(){
$(".load_time").hide();
});
  };
</script>
<script>
   function v_u_r_s(data) { 
    document.getElementById("Subbtn").disabled = true;
   var x = sessionStorage.getItem("vendor_request");
   if(x==''){
    dream_popUp("Please, enter the amount", 'vendor_request');
    document.getElementById("Subbtn").disabled = false;   
   }else if(x<50){
    dream_popUp("সর্বনিন্ম ৫০ টাকার বাজার করতে হবে", 'vendor_request');  
    document.getElementById("Subbtn").disabled = false; 
   }else if(!Number(x)){
    dream_popUp("Only number allow", 'vendor_request');  
    document.getElementById("Subbtn").disabled = false; 
   }else{
    $.post('vendor/ajax.php',{
       amount: x,
       Vendor: data,
       Customer: <?php echo $holder; ?>
      }, function (data, success) {
sessionStorage.removeItem("vendor_request");
document.getElementById("crazyForm").reset();
if(data == 'success'){
dream_popUp("Your request successsful", 'vendor_request');
document.getElementById("Subbtn").disabled = false;
setTimeout(function () { $(".user-request").hide(); }, 2000);
}
        });
   }
  }
</script>