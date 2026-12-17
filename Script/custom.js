//create a alert popup for many situations
function dream_popUp(msg, method) {
if(msg == 'Your request successsful'){
$("#crazyAlert").attr("onclick", "popUp_close('request')");
$(".pop-up-ur").addClass('pop-up-none');
}else{
$("#crazyAlert").attr("onclick", "popUp_close()");
$(".pop-up-ur").removeClass('pop-up-none');
}
if(method == 'topUp'){
$(".pop-up-re").show();
$('.pop-up-response').text(msg);
}else if(method == 'vendor_request'){
    $(".pop-up-ur").show();
    $('.pop-up-response').text(msg);   
}else if(method == 'vendor_response'){
  $(".pop-up-camp").show();
  $('.pop-up-camp .pop-up-container .pop-up-response').text(msg);   
}else if(method == 'menu'){
  $(".pop-up-m").show();
  $('.pop-up-m .pop-up-container .pop-up-response').text(msg);   
}else{
$(".pop-up-div").show();
$('.pop-up-response').text(msg);
}
  }
  function popUp_close(data){
if(data == 'request'){
  $(".user-request").hide();
}
    $(".pop-up-div").hide(); 
    $(".pop-up-re").hide(); 
    $(".pop-up-camp").hide(); 
    $(".pop-up-ur").hide(); 
    $(".pop-up-m").hide(); 
  }
//recharge tab
  function openRecharge(event, main) {
var i, re_links;
$(".service-div .re_tab").hide();
re_links = document.getElementsByClassName("re_links");
for (i = 0; i < re_links.length; i++) {
re_links[i].className = re_links[i].className.replace(" active", "");
}
$(".service-div"+' '+"#"+main).show();
event.currentTarget.className += " active";
  }
//back
function initial(data) {
  if(data == 'recharge'){
    $(".service-div").hide();
    $(".home-flex").show();
  }else if(data == 'user_request'){
    $(".user-request").hide(); 
  }else if(data == 'vendor'){
    $(".sub-service").hide(); 
  }else if(data == 'vendor_history' || data == 'pending_reqst' || data == 'vendor_report' || data == 'status'){
$(".children-service").hide(); 
  }else if(data == 'vendor_details'){
  $('.pop-up-page').hide();
  }else if(data == 'vendor_home'){
    $('.service-div').hide();
    $('.home-flex').show();
    }else if(data == 'first' || data == 'upgrade' || data == 'all'){
      $('.service-div').hide();
    }else if(data == 'pro_s'){
    $('.children-service').hide();
    }else if(data == 'edit_p'){
     $('.sub-service').hide();
    }
  }
//vendor shop - user request 
function userRequest(data, name) { 
$(".user-request").show();
$.post('vendor/ajax.php',{
  Request : data,
  shop: name
  }, function (data) {
  $(".user-request-handle").html(data);
    });
 }
//balance transfer tab
function Open_b(evt, Data) {
  var i, b_t, b_links;
  b_t = document.getElementsByClassName("b-tab");
  for (i = 0; i < b_t.length; i++) {
    b_t[i].style.display = "none";
  }
  b_links = document.getElementsByClassName("b-links");
  for (i = 0; i < b_links.length; i++) {
    b_links[i].className = b_links[i].className.replace(" active", "");
  }
  document.getElementById(Data).style.display = "block";
  evt.currentTarget.className += " active";
}
//not services
function notService() {
dream_popUp("This service will be ready soon");
  }
//user request
function v_user_request(data) { 
var x = $(data).val(); 
sessionStorage.setItem("vendor_request", x);
}
