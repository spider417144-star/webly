<?php ob_start();
 ?>
<?php include("header.php"); ?>
<?php include("config.php"); ?>
<?php

$id=$_REQUEST['id'];
$sql1=mysqli_query($con, "select * from city_tour where id=$id");
$data1=mysqli_fetch_array($sql1);

if($_REQUEST['update'])
{
    $name=$_REQUEST['name'];
    $photo=$_FILES['photo'];
    $photo_image_name=$photo['name'];
    $photo_tmp_name=$photo['tmp_name'];
    $target="citytoursphoto/$photo_image_name";
    $description= $_REQUEST['description'];
    
   if(mysqli_query($con, "update city_tour set name='$name', photo='$photo_image_name', description='$description' where id=$id")){
       move_uploaded_file($photo_tmp_name, $target);
       echo mysqli_error($con);
   }
 else {
    echo "Successfully changed !";    
   }
   
}

?>


<div id="rightContent">
    <h3>Gallery change</h3>
   
    <form method="post" enctype="multipart/form-data">
        Name:<input type="text" name="name" value="<?php echo $data1['name']; ?>"><br>
        Photo:<input type="file" name="photo"><br>

        <input type="submit" name="update" value="Update">
    </form>

    <div class="clear"></div>


</div>
</body>
</html>