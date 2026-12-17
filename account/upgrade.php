<?php
if(isset($_POST['user'])){
$holder = $_POST['user'];
?>
<button onclick="initial('upgrade')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Back to menu</span></button>
<br>
<button style="text-align: center;font-weight:600;text-transform: uppercase;" class="btn info">Please upgrade your account</button>
<div style="margin: 36px 0px;text-align:center;"><img src="pictures/upgrade.png" width="200px" alt=""></div>
<h4 style="text-align: center;font-size: 20px;text-transform: uppercase;">Premium Service Fee: 500 TK</h4>
<div style="text-align: center;margin: 5px 39px;color: #807878;"><span>The money will be transferred from the stock balance to credit balance.</span></div>
<br>
<button onclick="upgrade(200)" id="UPGRADE" style="text-align: center;font-weight: 600;background:dodgerblue;color:white;" class="btn info">Upgrade</button>
<?php
}
?>