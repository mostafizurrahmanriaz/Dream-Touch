<script>
    function serviceContainer(data) {
    $(".home-flex").hide();
    $(".service-div").show();
   if(data == 'recharge'){
     //recharge
     $.post("recharge/ajax.php", {
    data: <?php echo $holder; ?>
     }, function (data) {
      $(".service-container-div").html(data);
       });
     //
   }else if(data == 'v_shop'){
 //vendor shop
 $.post("vendor/ajax.php", {
   vData: <?php echo $holder; ?>
     }, function (data) {
    $(".service-container-div").html(data);
     });
     //
   }else if(data == 'bundle'){
 //bundle package
 $.post("bundle/offer.php", {
   bundle: <?php echo $holder; ?>
     }, function (data) {
    $(".service-container-div").html(data);
     });
     
   }
 }
 //sub service 
 function sub(data) {
if(data == 'search'){
  $(".sub-service").show();
}else if(data == 'pending'){
$(".children-service").show();
  $.post("vendor/ajax2.php", {
   pending: <?php echo $holder; ?>
     }, function (data) {
    $(".children-container").html(data);
     });
}else if(data == 'vendor_history'){
$(".children-service").show();
$.post("vendor/ajax2.php", {
vendor_history: <?php echo $holder; ?>
 }, function (data) {
 $(".children-container").html(data);
  });
}else if(data == 'user_history'){
$(".children-service").show();
$.post("vendor/ajax2.php", {
user_history: <?php echo $holder; ?>
 }, function (data) {
 $(".children-container").html(data);
  });
}else if(data == 'vendor_report'){
$(".children-service").show();
$.post("vendor/ajax2.php", {
vReport: <?php echo $holder; ?>
 }, function (data) {
 $(".children-container").html(data);
  });
}else if(data == 'status'){
$(".children-service").show();
$.post("vendor/ajax2.php", {
status: <?php echo $holder; ?>
 }, function (data) {
 $(".children-container").html(data);
  });
}
   }
</script>