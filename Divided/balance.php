<?php
if(isset($_COOKIE['token']) && $high>0){
?>
<div class="grid-container" style="background: white;box-shadow: 0px 0px 20px rgb(0 0 0 / 25%);border-radius: 20px;">
<div style="text-align: center;padding: 0px;box-shadow:none;">
<h3 style="margin-bottom: 6px;">My Balance</h3>
<img src="pictures/money.svg" width="137" alt="balance">
</div>
<div style="padding: 0px;box-shadow:none;margin: 17px 0px;">
<button class="balance_btn"><i style="color: #454e52;" class="fas fa-coins"></i> <span class="different_balance">Earning:</span> <span class="b_amount"><?php echo round($full['wallet'], 2); ?></span></button>
<hr class="h" style="margin-left: 6%;width: 95%;">
<button class="balance_btn"><i style="color: #454e52;" class="fas fa-coins"></i> <span class="different_balance">Stock:</span> <span class="b_amount"><?php echo round($full['stock'], 2); ?></span></button>
<hr class="h" style="margin-left: 6%;width: 95%;">
<button class="balance_btn"><i style="color: #454e52;" class="fas fa-coins"></i> <span class="different_balance">Credit:</span> <span class="b_amount"><?php echo round($full['credit'], 2); ?></span></button>
</div>
</div>
<br>
<div class="grid-container" style="grid-template-columns: auto;height: 300px;">
<div>
<h4>Balance History</h4>
</div>
</div>
<?php
}
?>