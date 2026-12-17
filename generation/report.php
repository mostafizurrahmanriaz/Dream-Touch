
<button onclick="initial('all')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">Report</span></button>
<br>
<table id="table"> 
                  <th style="border-bottom:1px solid #ddd;">Generation</th>
                   <th style="border-bottom:1px solid #ddd;">Basic</th>
                   <th style="border-bottom:1px solid #ddd;">Premium</th>
                   <th style="border-bottom:1px solid #ddd;">Total</th>
                  </tr>
                  <tr>
                  <td>Lvl 1</td>
                  <td>
<?php
//lvl 1 report
$select = "SELECT * FROM generation_report WHERE user_id = '$holder'";
$action = mysqli_query($db, $select) or die('Prolem have in select');
$fetch = mysqli_fetch_array($action);
//basic
$lvl1b = $fetch['1st_l_b'];
echo $lvl1b;
$lvl2b = $fetch['2nd_l_b'];
$lvl3b = $fetch['3rd_l_b'];
$lvl4b = $fetch['four_l_b'];
$lvl5b = $fetch['five_l_b'];
$lvl6b = $fetch['six_l_b'];
$lvl7b = $fetch['seven_l_b'];
$lvl8b = $fetch['eight_l_b'];
$lvl9b = $fetch['nine_l_b'];
$lvl10b = $fetch['ten_l_b'];
$total_basic = $lvl1b+$lvl2b+$lvl3b+$lvl4b+$lvl5b+$lvl6b+$lvl7b+$lvl8b+$lvl9b+$lvl10b;
//premium
$lvl1p = $fetch['1st_l_p'];
$lvl2p = $fetch['2nd_l_p'];
$lvl3p = $fetch['3rd_l_p'];
$lvl4p = $fetch['four_l_p'];
$lvl5p = $fetch['five_l_p'];
$lvl6p = $fetch['six_l_p'];
$lvl7p = $fetch['seven_l_p'];
$lvl8p = $fetch['eight_l_p'];
$lvl9p = $fetch['nine_l_p'];
$lvl10p = $fetch['ten_l_p'];
$total_premium = $lvl1p+$lvl2p+$lvl3p+$lvl4p+$lvl5p+$lvl6p+$lvl7p+$lvl8p+$lvl9p+$lvl10p;

//
?>         
              </td>
              <td><?php echo $lvl1p;?></td>
              <td><?php echo $lvl1b+$lvl1p ?></td>
                </tr>
                  <tr>      
                  <td>Lvl 2</td>
              <td><?php echo $lvl2b;?></td> 
              <td><?php echo $lvl2p ;?></td>
              <td><?php echo $lvl2b+$lvl2p ?></td>
                 </tr>
                  <tr>
                  <td>Lvl 3</td>
                  <td><?php echo $lvl3b;?></td> 
              <td><?php echo $lvl3p ;?></td>
              <td><?php echo $lvl3b+$lvl3p ?></td>
                  </tr>
                  <tr>
                  <td>Lvl 4</td>
                  <td><?php echo $lvl4b;?></td> 
              <td><?php echo $lvl4p ;?></td>
              <td><?php echo $lvl4b+$lvl4p ?></td>
                  </tr>
                  <tr>
                  <td>Lvl 5</td>
                  <td><?php echo $lvl5b;?></td> 
              <td><?php echo $lvl5p ;?></td>
              <td><?php echo $lvl5b+$lvl5p ?></td>
                  </tr>
                  <tr>
                  <td>Lvl 6</td>
                  <td><?php echo $lvl6b;?></td> 
              <td><?php echo $lvl6p ;?></td>
              <td><?php echo $lvl6b+$lvl6p ?></td>
                  </tr>
                  <tr>
                  <td>Lvl 7</td>
                  <td><?php echo $lvl7b;?></td> 
              <td><?php echo $lvl7p ;?></td>
              <td><?php echo $lvl7b+$lvl7p ?></td>
                  </tr>
                  <tr>
                  <td>Lvl 8</td>
                  <td><?php echo $lvl8b;?></td> 
              <td><?php echo $lvl8p ;?></td>
              <td><?php echo $lvl8b+$lvl8p ?></td>
                  </tr>
                  <tr>
                  <td>Lvl 9</td>
                  <td><?php echo $lvl9b;?></td> 
              <td><?php echo $lvl9p ;?></td>
              <td><?php echo $lvl9b+$lvl9p ?></td>
                  </tr>
                  <tr>
                  <td>Lvl 10</td>
                  <td><?php echo $lvl10b;?></td> 
              <td><?php echo $lvl10p ;?></td>
              <td><?php echo $lvl10b+$lvl10p ?></td>
                  </tr>
                  <tr>
                  <td>Whole</td>
                  <td><?php echo $total_basic; ?></td>
                  <td><?php echo $total_premium; ?></td>
                  <td><?php echo $total_basic+$total_premium; ?></td>
                  </tr>
                    </table>