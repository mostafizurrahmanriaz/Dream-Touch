<?php
require('../db.php');
if(isset($_POST['data'])){
    $holder = $_POST['data'];
?>
<div style="display: none;" class="load_time">
<div class="load-container"><div class="LazyLoader"></div></div>
</div>
<div class="pop-up-re" style="display: none;">
<div class="pop-up-container">
<h2 class="pop-up-response"></h2>
<br>
<button style="border: none;outline:none;background:none;color:dodgerblue;" class="pop-up-span" onclick="popUp_close()">OK</button>
</div>
</div>
<button onclick="initial('recharge')" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Mobile Recharge</span></button>
<div class="re-tab">
  <div><button class="re_links active" onclick="openRecharge(event, 're1')" id="fastest"><i class="fas fa-mobile"></i> <br>Recharge</button></div>
  <div><button class="re_links" onclick="openRecharge(event, 're2')"><i class="fas fa-history"></i> <br>History</button></div>
  <div><button class="re_links" onclick="openRecharge(event, 're3')"> <i class="far fa-clipboard"></i> <br>Report</button></div>
</div>
<hr class="h">
<br>
<div id="re1" class="re_tab" style="display: block;">
<?php include "recharge.php"; ?>
</div>
<div id="re2" class="re_tab">
<?php include "history.php"; ?>
</div>
<div id="re3" class="re_tab">
<?php include "report.php"; ?>
</div>
<?php
}
if(isset($_POST['user'])){
    $holder = $_POST['user'];
    ?>

<div class="table-container">
<table id="table">
          <thead class="table-header">
						<tr>
							<th>Number</th>
							<th>Amount</th>
							<th>Operator</th>
							<th>Status</th>
							<th>TrxID</th>
							 <th>Date</th>
							 <th>Time</th>
						</tr>
            </thead>
    <?php 
    
        $limit = 10;
        if(isset($_GET["page"])){
            $page = $_GET["page"];
        }else{
            $page = 1;
        }
        $offset = ($page-1)*$limit;
	$selection = "SELECT * FROM recharge WHERE user_id='$holder' order by id DESC LIMIT {$offset}, {$limit}";
	$act = mysqli_query($db, $selection);
	while($holding = mysqli_fetch_array($act)){
	?>

						<tr>
							<td>
<?php echo $holding["phone"]; ?>
							</td>
							<td>
<?php echo $holding["amount"];  ?>
							</td>
							<td>
<span style="text-transform: capitalize;"><?php echo $holding["sim"]; ?></span>
							</td>
							<td>
<?php								
if($holding["status"] === "Pending"){
echo "<span style='color: #ff0057;text-transform: uppercase;'>$holding[6]</span>";
}elseif($holding["status"] === "Success"){
echo "<span style='color: #009688;text-transform: uppercase;'>$holding[6]</span>";	
}elseif($holding["status"] === "Processing"){
echo "<span style='color: #3f51b5;text-transform: uppercase;'>$holding[6]</span>";	
}
?>
							</td>
							<td>
<?php echo $holding["t_id"];?>
							</td>
							<td>
<?php echo $holding["date"];  ?>
							</td>
							<td>
<?php echo $holding["time"];?>
							</td>
						</tr>
						<?php }?>
					</table>
                    </div>
    <?php
}
?>