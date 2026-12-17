<!-- Grid -->
<?php 
if($high == 0 || !isset($_COOKIE['token'])){
?>
<script>
function allOver() { 
dream_popUp("You do not login");
 }
</script>
<?php
}
?>
<div class="home-flex">
  <div id="defaultRe" <?php if($high > 0 && isset($_COOKIE['token'])){ ?> onclick="serviceContainer('recharge')" <?php }else{ ?>onclick="allOver();" <?php } ?>>
  <img src="pictures/smartphone.svg" alt="Avatar">
<br>
<span>Mobile <br> Top up</span>
  </div>
  <div <?php if($high > 0 && isset($_COOKIE['token'])){ ?> onclick="serviceContainer('v_shop')" <?php }else{ ?>onclick="allOver();" <?php } ?>>
  <img src="pictures/shop.svg" alt="Avatar">
<br>
<span>Vendor <br> Shop</span>
  </div>
  <div <?php if($high > 0 && isset($_COOKIE['token'])){ ?> onclick="notService('o_shop')" <?php }else{ ?>onclick="allOver();" <?php } ?>>
  <img src="pictures/offer.svg" alt="Avatar">
<br>
<span>Bundle <br> Package</span>
  </div>  
</div>
<br>
<!--2nd home box -->
<div class="home-flex">
<div <?php if($high > 0 && isset($_COOKIE['token'])){ ?> onclick="notService('o_shop')" <?php }else{ ?>onclick="allOver();" <?php } ?>>
  <img src="pictures/cart.svg" alt="Avatar">
<br>
<span>Online <br> Shop</span>
  </div> 
  <div <?php if($high > 0 && isset($_COOKIE['token'])){ ?> onclick="serviceContainer('bundle')" <?php }else{ ?>onclick="allOver();" <?php } ?>>
  <img src="pictures/gift.svg" alt="Avatar">
<br>
<span>Offer <br> Package</span>
  </div>
  <div <?php if($high > 0 && isset($_COOKIE['token'])){ ?> onclick="notService('air')" <?php }else{ ?>onclick="allOver();" <?php } ?>>
  <img src="pictures/plane.svg" alt="Avatar">
<br>
<span>Air <br> Ticket</span>
  </div> 
</div>
<br>
<!--3rd home box -->
<div class="home-flex">
<div <?php if($high > 0 && isset($_COOKIE['token'])){ ?> onclick="notService('ride')" <?php }else{ ?>onclick="allOver();" <?php } ?>>
  <img src="pictures/car.svg" alt="Avatar">
<br>
<span>Ride <br> Sharing</span>
  </div> 
  <div <?php if($high > 0 && isset($_COOKIE['token'])){ ?> onclick="notService('hotel_b')" <?php }else{ ?>onclick="allOver();" <?php } ?>>
  <img src="pictures/hotel.svg" alt="Avatar">
<br>
<span>Hotel <br> Booking</span>
  </div>
  <div <?php if($high > 0 && isset($_COOKIE['token'])){ ?> onclick="notService('blood')" <?php }else{ ?>onclick="allOver();" <?php } ?>>
  <img src="pictures/blood.svg" alt="Avatar">
<br>
<span>Blood <br> Donate</span>
  </div> 
</div>
<br>
<!--4 home box -->
<div class="home-flex">
<div <?php if($high > 0 && isset($_COOKIE['token'])){ ?> onclick="notService('pro')" <?php }else{ ?>onclick="allOver();" <?php } ?>>
  <img src="pictures/pro.svg" alt="Avatar">
<br>
<span>Any <br> Service</span>
  </div> 
  <div>
  <img src="pictures/bus.svg" alt="Avatar">
<br>
<span>Bus <br> Ticket</span>
  </div>
  <div>
  <img src="pictures/electricity.svg" alt="Avatar">
<br>
<span>Electricity <br> Bill</span>
  </div> 
</div>
<br>
<!--5 home box -->
<div style="text-align: center;"><span style="font-size: 13px;">All reserved by Dream Employment Limited</span></div>