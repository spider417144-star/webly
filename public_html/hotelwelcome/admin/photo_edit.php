<?php ob_start();
 ?>
<?php include("header.php"); ?>
<?php include("config.php"); ?>
<?php

$id=$_REQUEST['id'];
$sql=mysqli_query($con, "select topic from photo_change where id=$id");
$data=mysqli_fetch_array($sql);

if($_REQUEST['save'])
{

   $photo=$_FILES['photo'];
    $photo_image_name=$photo['name'];
    $photo_tmp_name=$photo['tmp_name'];
    $target="photochange/$photo_image_name";
   if(mysqli_query($con, "update photo_change set photo='$photo_image_name' where id=$id")){
       move_uploaded_file($photo_tmp_name, $target);
       echo mysqli_error($con);
   }
 else {
    echo "Photo Successfully changed !";    
   }
   
}

?>


<div id="rightContent">
    <h3>Change photo</h3>
    <h4><?php echo ucfirst($data['topic']);?></h4>
    <form method="post" enctype="multipart/form-data">
        photo:<input type="file" name="photo">
       
        <input type="submit" name="save" value="Update">
    </form>

    <div class="clear"></div>


</div>
</body>
</html>