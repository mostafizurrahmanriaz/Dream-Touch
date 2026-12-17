<script>
//mobile recharge
function reCharge() {
$(document).ajaxStart(function(){
document.getElementById("Crazy_submit").disabled = true;
$(".load_time").show();
});
$(document).ajaxComplete(function(){
document.getElementById("Crazy_submit").disabled = false;
$(".load_time").hide();
});
var mobile = $("#service-div .re_number").val();
var tk = $("#service-div .amount").val();
var op = $("#service-div .custom_select").val();
var tp = $("#service-div .type").val();
var balance = <?php echo $full['stock']; ?>;
var nTos = mobile.toString();
var separate = nTos.split("");
var inDex = separate[0]+separate[1]+separate[2];
//validation
if(mobile.length!==11){
  dream_popUp("Number must be 11 digit", 'topUp');
}else if(tk<9){
  dream_popUp("Amount gather than 9 TK", 'topUp');
}else if(op == 'Operator'){
  dream_popUp("Please select operator", 'topUp');
}else if(balance<tk){
  dream_popUp("You havn't sufficient stock balance", 'topUp');
}else if(!Number(mobile) || !Number(tk)){
    dream_popUp("Only number allow", 'topUp');
}else if(inDex ==='018' && op === 'robi' || inDex === '017' && op === 'gp' || inDex === '016' && op === 'airtel' || inDex === '019' && op === 'bl' || inDex === '015' && op === 'tk' || inDex ==='013' && op === 'gp'|| inDex ==='014' && op === 'bl' || inDex ==='013' && op === 'Skitto'){
    //send to database
    $.post("recharge/to_recharge.php", {
      phone: mobile,
      amount: tk,
      operator: op,
      type: tp,
      id: '<?php echo $store ?>'
      }, function (data, success) {
      console.log(data);
       if(data == 'success'){
        dream_popUp("Your request has been success", 'topUp'); 
      $.post("recharge/ajax.php", {
      user: '<?php echo $holder ?>',
      },function (data) {
$("#service-div #re2").html(data);
        });
       }
       });
       //reset form
       document.querySelector("#service-div #reForm").reset();
}else{
    dream_popUp("Invalid operator", 'topUp');  
}
}
//
function pending_request(data, u, id, amount) { 
$(document).ajaxStart(function(){
$(".load_time").show();
});
document.getElementById("Pan_btn").disabled = true;
  $.post('vendor/ajax2.php',{
    response : data,
    v_id: <?php echo $holder; ?>,
    unique: u,
    user_id: id, 
    balance: amount,
    stock: <?php echo $full['stock']; ?>
    }, function (data) {
   //
   $.post('vendor/ajax2.php',{
    select: <?php echo $holder; ?>,
    }, function (data) {
$(".children-container").html(data);
    });
//
      $(document).ajaxComplete(function(){
  $(".load_time").hide();
  if(data == 400){
dream_popUp("Not enough balance", "vendor_response");
document.getElementById("Pan_btn").disabled = false;
}else if(data == 200){
  dream_popUp("Success", "vendor_response");
}
  document.getElementById("Pan_btn").disabled = false;
});
 });
 }
//vendor view 
function  vendor_view(data){ 
$('.pop-up-page').show();
$.post("vendor/ajax2.php", {
Details: data
 }, function (data) {
 $(".pop-up-page-container").html(data);
  });
 }
 //row
 function row(){
var x = $("#row").val();
$.post("vendor/ajax2.php", {
row: <?php echo $holder; ?>,
page: x
 }, function (data) {
$('.children-container .table-import').html(data);
  });
 }
//generation
function generation(data, id){
if(data == 'g'){
var x = $('#ul').val();
$.post('generation/ajax.php',{
    user: <?php echo $holder; ?>,
    g: x
    }, function (data) {
$("#Gtable").html(data);
    });
}else if(data == 'report'){
$.post('generation/ajax.php',{
    report: <?php echo $holder; ?>
    }, function (data) {
$(".service-div").show();
$(".service-container-div").html(data);
    });
}else{
$(".service-div").show();
$.post('generation/ajax.php',{
    myLvl: id
    }, function (data) {
$(".service-container-div").html(data);
    });
}
}
function upgrade(data){
if(data == 200){
$(document).ajaxStart(function () {
$(".load_time").show();
});
document.getElementById("UPGRADE").disabled = true;
var b = <?php echo $full['stock']; ?>;
var s = '<?php echo $full['status']; ?>';
if(b<500 || s == 'Premium'){
dream_popUp("Balance not enough", 'menu');
document.getElementById("UPGRADE").disabled = false;
}else{
//
$.post('account/go.php',{
    user: <?php echo $holder; ?>
    }, function (data) { 
  if(data == 200){
dream_popUp("You are become a premium member", 'menu');
    $(document).ajaxComplete(function () {
$(".load_time").hide();
history.go(0);
  });
  }
     });
//
}
}else{
$(".service-div").show();
  $.post('account/upgrade.php',{
    user: <?php echo $holder; ?>
    }, function (data) {
$(".service-container-div").html(data);
    });
}
}
//menu
function menu(data){
$(".service-div").show();
if(data == 'p_report'){
$.post('account/premium_r.php',{
user: <?php echo $holder; ?>
}, function (data) {
$(".service-container-div").html(data);
    });
}else if(data == 'transfer'){
  $.post('container/balance_transfer.php',{
user: <?php echo $holder; ?>,
phone: <?php echo $full['phone']; ?>
}, function (data) {
$(".service-container-div").html(data);
    });
}else if(data == 'withdraw'){
  $.post('container/withdraw.php',{
user: <?php echo $holder; ?>,
}, function (data) {
$(".service-container-div").html(data);
    });
}else if(data == 'deposit'){
  $.post('container/deposit.php',{
user: <?php echo $holder; ?>,
}, function (data) {
$(".service-container-div").html(data);
    });
}else if(data == 'profile'){
  $.post('profile/main.php',{
user: <?php echo $holder; ?>,
}, function (data) {
$(".service-container-div").html(data);
    });
}else if(data == 'setting'){
  $.post('setting/profile.php',{
user: <?php echo $holder; ?>,
}, function (data) {
$(".service-container-div").html(data);
    });
}else if(data == 'p_history'){
  $.post('account/premium_history.php',{
user: <?php echo $holder; ?>,
}, function (data) {
$(".service-container-div").html(data);
    });
}else if(data == 'help'){
  $.post('container/help_support.php',{
user: <?php echo $holder; ?>,
}, function (data) {
$(".service-container-div").html(data);
    });
}
}
//balance transfer
function balance(){
$(document).ajaxStart(function () {
$(".load_time").show();
});
var type = $("#type").val();
var phone = $("#phone").val();
var amount = $("#amount").val();
if(phone.length!=11){
dream_popUp("phone number must be 11 digit", 'menu');
}else if(!Number(phone) || !Number(amount)){
dream_popUp("Only number allow", 'menu');
}else{
document.getElementById("balance").disabled = true;
$.post('container/ajax.php', {
type: type,
phone: phone,
amount: amount,
user_id: '<?php echo $holder; ?>',
id: '<?php echo $full['u_id']; ?>'
}, function (data) {
dream_popUp(data, 'menu');
  });
$(document).ajaxComplete(function () {
$(".load_time").hide();
document.getElementById("balance").disabled = false;
});
}
}
//withdraw 
function withdraw(x){
x.setAttribute("disabled", true);
$(document).ajaxStart(function () {
$(".load_time").show();
});
var w = $('.Withdraw').val();
var w_amount = $('.w-amount').val();
var w_number = $('.w-number').val();
$.post('container/to_withdraw.php',{
id: '<?php echo $full['u_id']; ?>',
method: w,
amount: w_amount,
number: w_number
}, function (data) {
if(data == 'success'){
$.post('container/withdraw_table.php',{
user: <?php echo $holder; ?>,
}, function (data) {
$("#Withdraw_table").html(data);
});
}
dream_popUp(data, 'menu');
$(document).ajaxComplete(function () {
$(".load_time").hide();
x.removeAttribute("disabled");
});
    });
}
//deposit
function deposit(x){
x.setAttribute("disabled", true);
$(document).ajaxStart(function () {
$(".load_time").show();
});
var d = $('.deposit').val();
var d_amount = $('.d-amount').val();
var d_number = $('.d-number').val();
var t = $('.trnx').val();
$.post('container/to_deposit.php',{
id: '<?php echo $full['u_id']; ?>',
method: d,
amount: d_amount,
number: d_number,
trnx: t
}, function (data) {
if(data == 'success'){
//
$.post('container/deposit_table.php',{
user: <?php echo $holder; ?>,
}, function (data) {
$("#DjDeposit").html(data);
});
//
}
dream_popUp(data, 'menu');
$(document).ajaxComplete(function () {
$(".load_time").hide();
x.removeAttribute("disabled");
});
    });
}
//setting
function setting(data) {  
if(data == 'profile'){
$(".children-service").show();
$.post('profile/setting.php',{
user: <?php echo $holder; ?>,
}, function (data) {
$(".children-container").html(data);
    });
}else if(data == 'password'){
$(".children-service").show();
$(".children-container").load('security/password.php');
}
}
function edit(data, evt) {
if(data == 'profile'){
  $(".sub-service").show();
$.post('profile/edit.php',{
user: <?php echo $holder; ?>,
}, function (data) {
$(".sub-service-container").html(data);
    });
}else if(data == 'save'){
evt.setAttribute("disabled", true);
$(document).ajaxStart(function () {
$(".load_time").show();
});
var name = $("#name").val();
var email = $("#email").val();
var work = $("#work").val();
var addr = $("#addr").val();
var birth = $("#birth").val();
var bio = $("#bio").val();
var arr = [name, email, addr, work, birth, bio];
//
$.post('profile/update.php',{
user: <?php echo $holder; ?>,
form: arr
}, function (data) {
dream_popUp(data, 'menu');
$(document).ajaxComplete(function () {
$(".load_time").hide();
evt.removeAttribute("disabled");
});
    });
//
}
  }
//password
function password(x) {
$(document).ajaxStart(function () {
$(".load_time").show();
});
var pass1 = $("#current_pass").val();
var pass2 = $("#new_pass").val();
var pass3 = $("#confirm_pass").val();
if(pass2.length<6 || pass3.length<6){
dream_popUp("Password must be 6 character", "menu");
}else{
x.setAttribute("disabled", true);
$.post('security/change_pass.php',{
user: <?php echo $holder; ?>,
pass1: pass1,
pass2: pass2,
pass3: pass3
}, function (data) {
dream_popUp(data, 'menu');
$(document).ajaxComplete(function () {
$(".load_time").hide();
x.removeAttribute("disabled");
document.getElementById("DjForm").reset();
});
});
}
}
//offer
function offer(data) { 
$("#Service .children-service").show();
  $.post('bundle/select.php',{
user: <?php echo $holder; ?>,
offer: data
}, function (data) {
$("#Service .children-container").html(data);
    });
 }
function offer_submit(self, data, id) { 
$(document).ajaxStart(function () {
$(".load_time").show();
});
var phone = sessionStorage.getItem("offer");
var amount = data;
var stock = <?php echo $full['stock']; ?>;
if(stock<amount){
dream_popUp("Not enough balance", "vendor_response");
}else if(phone.length!=11 || phone == ''){
dream_popUp("phone number 11 digit", "vendor_response");
}else{
//
self.setAttribute("disabled", true);
$.post('bundle/insert.php',{
user: <?php echo $holder; ?>,
phone: phone,
amount: amount,
id: id
}, function (data) {
sessionStorage.removeItem("offer");
dream_popUp(data, 'vendor_response');
if(data == 'success'){
setTimeout(function () { $("#Service .children-service").hide(); }, 2000);
}
$(document).ajaxComplete(function () {
$(".load_time").hide();
});
});
//
}
}
function offer_number(data) { 
var x = $(data).val();
sessionStorage.setItem("offer", x);
}
</script>