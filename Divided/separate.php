<div class="pop-up-div" style="display: none;">
<div class="pop-up-container">
<h2 class="pop-up-response"></h2>
<br>
<button style="border: none;outline:none;background:none;color:dodgerblue;" class="pop-up-span" onclick="popUp_close()">OK</button>
</div>
</div>
<div style="display: none;" class="service-div">
<div class="pop-up-m" style="display: none;">
<div class="pop-up-container">
<h2 class="pop-up-response"></h2>
<br>
<button style="border: none;outline:none;background:none;color:dodgerblue;" class="pop-up-span" onclick="popUp_close()">OK</button>
</div>
</div>
<div style="display: none;" class="load_time">
<div class="load-container"><div class="LazyLoader"></div></div>
</div>
<div class="service-container-div"></div>
<div style="display: none;" class="children-service">
<div class="pop-up-m" style="display: none;">
<div class="pop-up-container">
<h2 class="pop-up-response"></h2>
<br>
<button style="border: none;outline:none;background:none;color:dodgerblue;" class="pop-up-span" onclick="popUp_close()">OK</button>
</div>
</div>
<div style="display: none;" class="load_time">
<div class="load-container"><div class="LazyLoader"></div></div>
</div>
<div class="children-container"></div>
<div style="display: none;" class="sub-service"><div class="sub-service-container"></div>
<div class="pop-up-m" style="display: none;">
<div class="pop-up-container">
<h2 class="pop-up-response"></h2>
<br>
<button style="border: none;outline:none;background:none;color:dodgerblue;" class="pop-up-span" onclick="popUp_close()">OK</button>
</div>
</div>
<div style="display: none;" class="load_time">
<div class="load-container"><div class="LazyLoader"></div></div>
</div>
</div>
</div>
</div>
<script>
    // When the user clicks anywhere outside of the modal, close it
    window.onclick = function(event) {
    var modal = document.getElementsByClassName('pop-up-div');
  if (event.target == modal[0]) {
    modal[0].style.display = "none";
  }
  var mosa = document.getElementsByClassName('pop-up-re');
  if (event.target == mosa[0]) {
    mosa[0].style.display = "none";
  }
  var remove = document.getElementsByClassName('pop-up-none');
  if (event.target == remove[0]) {
    remove[0].style.display = "none";
    $(".user-request").hide();
  }
  var legal = document.getElementsByClassName('pop-up-ur');
  if (event.target == legal[0]) {
    legal[0].style.display = "none";
  }
  var remover = document.getElementsByClassName('pop-up-m');
  if (event.target == remover[0]) {
    remover[0].style.display = "none";
  }
  }
</script>