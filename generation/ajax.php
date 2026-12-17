<?php
require('../db.php');
if(isset($_POST['user'])){
 $holder = $_POST['user'];
 $g = $_POST['g'];
//generation 1
//fetch user information

$s_sponsor = "SELECT * FROM user WHERE sponsor_id = '$holder'";
$boom = mysqli_query($db, $s_sponsor) or die('Not connected s_sponsor');
while($see = mysqli_fetch_array($boom)){?>
<?php
if($g ==1){
?>
<tr>
<td><?php echo $see['name'] ?></td>
<td><?php echo $see['phone'] ?></td>
<td><?php echo $see['status'] ?></td>
<td><button onclick="generation('view', <?php echo $see['user_id']; ?>)" style="color: dodgerblue;" class="noneBtn">View</button></td>
</tr>
<?php 
}
$g_2_u = $see['user_id'];


//generation 2
    //fetch user information
    $g_2_s = "SELECT * FROM user WHERE sponsor_id = '$g_2_u'";
    $quick = mysqli_query($db, $g_2_s) or die('Check line of 522'); 
    while($look = mysqli_fetch_array($quick)){
        if($g ==2){         
        ?>

    <tr>
    <td><?php echo $look['name'] ?></td>
    <td><?php echo $look['phone'] ?></td>
    <td><?php echo $look['status'] ?></td>
    <td><button onclick="generation('view', <?php echo $look['user_id']; ?>)" style="color: dodgerblue;" class="noneBtn">View</button></td>
    </tr>
    <?php 
    }
$g_3_u = $look['user_id'];
//generation 3
    //fetch user information
    $g_3_s = "SELECT * FROM user WHERE sponsor_id = '$g_3_u'";
    $fire = mysqli_query($db, $g_3_s) or die('Selection problem'); 
    while($holding = mysqli_fetch_array($fire)){
        if($g ==3){         
        ?>

    <tr>
    <td><?php echo $holding['name'] ?></td>
    <td><?php echo $holding['phone'] ?></td>
    <td><?php echo $holding['status'] ?></td>
    <td><button onclick="generation('view', <?php echo $holding['user_id']; ?>)" style="color: dodgerblue;" class="noneBtn">View</button></td>
    </tr>
    <?php 
    }
    $g_4_u = $holding['user_id'];
  //generation 4
    //fetch user information
    $g_4_s= "SELECT * FROM user WHERE sponsor_id = '$g_4_u'";
    $mistake = mysqli_query($db, $g_4_s) or die('Check here'); 
    while($door = mysqli_fetch_array($mistake)){
        if($g ==4){         
        ?>

    <tr>
    <td><?php echo $door['name'] ?></td>
    <td><?php echo $door['phone'] ?></td>
    <td><?php echo $door['status'] ?></td>
    <td><button onclick="generation('view', <?php echo $door['user_id']; ?>)" style="color: dodgerblue;" class="noneBtn">View</button></td>
    </tr>
    <?php 
    }
  $g_5_u = $door['user_id'];
//generation 5
    //fetch user information
    $g_5_s = "SELECT * FROM user WHERE sponsor_id = '$g_5_u'";
    $right = mysqli_query($db, $g_5_s) or die('Check here'); 
    while($okay = mysqli_fetch_array($right)){
        if($g ==5){         
        ?>

    <tr>
    <td><?php echo $okay['name'] ?></td>
    <td><?php echo $okay['phone'] ?></td>
    <td><?php echo $okay['status'] ?></td>
    <td><button onclick="generation('view', <?php echo $okay['user_id']; ?>)" style="color: dodgerblue;" class="noneBtn">View</button></td>
    </tr>
    <?php 
    }
  
    $g_6_u = $okay['user_id'];
    //generation 6
        //fetch user information
        $g_6_s = "SELECT * FROM user WHERE sponsor_id = '$g_6_u'";
        $booyah = mysqli_query($db, $g_6_s) or die('Check here'); 
        while($live = mysqli_fetch_array($booyah)){
            if($g ==6){         
            ?>
    
        <tr>
        <td><?php echo $live['name'] ?></td>
        <td><?php echo $live['phone'] ?></td>
        <td><?php echo $live['status'] ?></td>
        <td><button onclick="generation('view', <?php echo $live['user_id']; ?>)" style="color: dodgerblue;" class="noneBtn">View</button></td>
        </tr>
        <?php 
        }
      
    
        $g_7_u = $live['user_id'];
   //generation 7
        //fetch user information
        $g_7_s = "SELECT * FROM user WHERE sponsor_id = '$g_7_u'";
        $custom = mysqli_query($db, $g_7_s) or die('Check here'); 
        while($life = mysqli_fetch_array($custom)){
            if($g ==7){         
            ?>
    
        <tr>
        <td><?php echo $life['name'] ?></td>
        <td><?php echo $life['phone'] ?></td>
        <td><?php echo $life['status'] ?></td>
        <td><button onclick="generation('view', <?php echo $life['user_id']; ?>)" style="color: dodgerblue;" class="noneBtn">View</button></td>
        </tr>
        <?php 
        }
        $g_8_u = $life['user_id'];
        //generation 8
             //fetch user information
             $g_8_s = "SELECT * FROM user WHERE sponsor_id = '$g_8_u'";
             $ice = mysqli_query($db, $g_8_s) or die('Check here'); 
             while($cover = mysqli_fetch_array($ice)){
                 if($g ==8){         
                 ?>
         
             <tr>
             <td><?php echo $cover['name'] ?></td>
             <td><?php echo $cover['phone'] ?></td>
             <td><?php echo $cover['status'] ?></td>
             <td><button onclick="generation('view', <?php echo $cover['user_id']; ?>)" style="color: dodgerblue;" class="noneBtn">View</button></td>
             </tr>
             <?php 
             }
             $g_9_u = $cover['user_id'];
             //generation 9
                  //fetch user information
                  $g_9_s = "SELECT * FROM user WHERE sponsor_id = '$g_9_u'";
                  $purple = mysqli_query($db, $g_9_s) or die('Check here'); 
                  while($rohim = mysqli_fetch_array($purple)){
                      if($g ==9){         
                      ?>
              
                  <tr>
                  <td><?php echo $rohim['name'] ?></td>
                  <td><?php echo $rohim['phone'] ?></td>
                  <td><?php echo $rohim['status'] ?></td>
                  <td><button onclick="generation('view', <?php echo $rohim['user_id']; ?>)" style="color: dodgerblue;" class="noneBtn">View</button></td>
                  </tr>
                  <?php 
                  }
                  $g_10_u = $rohim['user_id'];
                  //generation 10
                       //fetch user information
                       $g_10_s = "SELECT * FROM user WHERE sponsor_id = '$g_10_u'";
                       $karim = mysqli_query($db, $g_10_s) or die('Check here'); 
                       while($musfiq = mysqli_fetch_array($karim)){
                           if($g ==10){         
                           ?>
                   
                       <tr>
                       <td><?php echo $musfiq['name'] ?></td>
                       <td><?php echo $musfiq['phone'] ?></td>
                       <td><?php echo $musfiq['status'] ?></td>
                       <td><button onclick="generation('view', <?php echo $musfiq['user_id']; ?>)" style="color: dodgerblue;" class="noneBtn">View</button></td>
                       </tr>
                       <?php 
                       }
                     
                       
                     }  
                  
                }  
             
           }  
        
      }


        
      }
    
    
  }

  }



}
}
}
}
if(isset($_POST['myLvl'])){
    $holder = $_POST['myLvl'];
?>
<button onclick="initial('first')" style="margin: 8px 0px;" class="btn info arrow"><i class="fas fa-arrow-left"></i> <span style="margin-left: 20px;color: #1f1f1f;font-family: -webkit-pictograph;font-weight: 600;">First Level</span></button>
<br>
<table class="table">
<tr> 
<th>User Name</th>
<th>Number</th>
<th>Status</th>
</tr>
<?php
        //fetch user information
        $g_2_s = "SELECT * FROM user WHERE sponsor_id = $holder";
        $quick = mysqli_query($db, $g_2_s) or die('error'); 
        while($look = mysqli_fetch_array($quick)){     
            ?>
    
        <tr>
        <td><?php echo $look['name'] ?></td>
        <td><?php echo $look['phone'] ?></td>
        <td><?php echo $look['status'] ?></td>
        </tr>
        <?php 
}
?>
</table>
<?php
}
if(isset($_POST['report'])){
error_reporting(0);
$holder = $_POST['report'];
include 'report.php';
}
?>