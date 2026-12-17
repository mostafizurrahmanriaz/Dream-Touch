<?php
if(isset($_COOKIE['token']) && $high>0){
?>
<h4 style="text-align: center;">My Team</h4>
<br>
<select id="ul" onchange="generation('g')">
<option>1</option>
<option>2</option>
<option>3</option>
<option>4</option>
<option>5</option>
<option>6</option>
<option>7</option>
<option>8</option>
<option>9</option>
<option>10</option>
</select>
<table id="Gtable" class="table"> 
<tr>
<th>User Name</th>
<th>Number</th>
<th>Status</th>
<th>Action</th>
</tr>
<?php
//fetch user information
$info = "SELECT * FROM user WHERE sponsor_id = $holder";
$quick = mysqli_query($db, $info) or die('Problem'); 
while($look = mysqli_fetch_array($quick)){
?>
<tr>
<td><?php echo $look['name'] ?></td>
<td><?php echo $look['phone'] ?></td>
<td><?php echo $look['status'] ?></td>
<td><button onclick="generation('view', <?php echo $look['user_id']; ?>)" style="color: dodgerblue;" class="noneBtn">View</button></td>
</tr>
<?php 
}
?>
</table>
<?php
}
?>
