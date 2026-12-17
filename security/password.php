<button onclick="initial('pro_s')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Back to setting</span></button>
<form id="DjForm">
<label for="pass">Current Password</label>
<input type="password" id="current_pass" name="pass1" placeholder="Current password" autocomplete="Current-password">
<label for="new_pass">New Password</label>
<input type="password" id="new_pass" name="pass2" placeholder="New password" autocomplete="New-password">
<label for="pass">Confirm Password</label>
<input type="password" id="confirm_pass" name="pass3" placeholder="Confirm password" autocomplete="Confirm-password">
</form>
<button onclick="password(this)" class="btn info arrow" style="text-align: center;">Change</button>