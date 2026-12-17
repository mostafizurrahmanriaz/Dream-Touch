<?php
if(isset($_POST['user'])){
?>
<button onclick="initial('all')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Back to menu</span></button>
<span>Account Setting</span>
<br><br>
<div onclick="setting('profile')" style="grid-template-columns: auto" class="grid-container"><div style="line-height: 1.5;"><i style="font-size: 19px;color: #5a5252;" class="far fa-address-card"></i> <span style="font-size: 16px;margin: 0px 6px;">Profile Setting</span>
<br>
<span class="setting_desc" style="margin: 0px 31px;">name, email and addresses</span>
</div></div>
<br>
<div onclick="setting('password')"  style="grid-template-columns: auto" class="grid-container"><div style="line-height: 1.5;"><i class="fas fa-lock"></i> <span style="font-size: 16px;margin: 0px 6px;">Security</span>
<br>
<span class="setting_desc" style="margin: 0px 31px;">Change password</span>
</div></div>
<?php
}
?>