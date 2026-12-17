<?php
require('../db.php');
if(isset($_POST['user'])){
$holder = $_POST['user'];
?>
<button onclick="initial('all')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Back to menu</span></button>
<b></b>
   <table class="table">
        <tr>
            <th>Level</th>
            <th>User</th>
            <th>Comission</th>
            <th>Date</th>
            <th>time</th>
        </tr>
        <?php 
    $quick = "SELECT * FROM premium_history  WHERE user_id ='$holder' order by id DESC";
$back = mysqli_query($db, $quick);
while($simple = mysqli_fetch_array($back)){
$who = $simple['who'];

$draw = "SELECT * FROM user WHERE user_id = '$who'";
$load = mysqli_query($db, $draw);
$load = mysqli_fetch_array($load);

    ?>
  
        <tr>
<td><?php echo $simple['position'] ?></td>
<td><?php echo $load['name'] ?></td>
<td><?php echo $simple['get']; ?></td>
<td><?php echo $simple['date']; ?></td>
<td><?php echo $simple['time']; ?></td>
        </tr>
   
    <?php
}

?>
</table>
<?php
}
?>