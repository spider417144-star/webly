<?php ob_start();
 ?>
<?php include("header.php"); ?>
<?php include("config.php"); ?>
<?php

$id=$_REQUEST['id'];
$sql1=mysqli_query($con, "select * from fleets where id=$id");
$data1=mysqli_fetch_array($sql1);

if($_REQUEST['update'])
{
    $type=$_REQUEST['type'];
    $car=$_REQUEST['car'];
    $photo=$_FILES['photo'];
    $photo_image_name=$photo['name'];
    $photo_tmp_name=$photo['tmp_name'];
    $target="fleetsphoto/$photo_image_name";
    $seating=$_REQUEST['seating'];
    $air=$_REQUEST['air'];
    $manufacturer= $_REQUEST['manufacturer'];
    
   if(mysqli_query($con, "update fleets set type='$type', car='$car', photo='$photo_image_name', seating='$seating', air='$air', manufacturer='$manufacturer' where id=$id")){
       move_uploaded_file($photo_tmp_name, $target);
       echo mysqli_error($con);
   }
 else {
    echo "Successfully changed !";    
   }
   
}

?>


<div id="rightContent">
    <h3>Fleets change</h3>
   
    <form method="post" enctype="multipart/form-data">
        Type:<input type="text" name="type" value="<?php echo $data1['type']; ?>"><br>
        Car:<input type="text" name="car" value="<?php echo $data1['car']; ?>"><br>
        Photo:<input type="file" name="photo"><br>
        Seating:<input type="text" name="seating" value="<?php echo $data1['seating']; ?>"><br>
        Air Conditioned:<input type="text" name="air" value="<?php echo $data1['air']; ?>"><br>
        Manufacturer:<input type="text" name="manufacturer" value="<?php echo $data1['manufacturer']; ?>"><br>
        
        <input type="submit" name="update" value="Update">
    </form>

    <div class="clear"></div>


</div>
</body>
</html>