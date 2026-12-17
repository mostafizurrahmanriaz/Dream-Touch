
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