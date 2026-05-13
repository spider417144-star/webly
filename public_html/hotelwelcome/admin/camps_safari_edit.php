<?php ob_start();
 ?>
<?php include("header.php"); ?>
<?php include("config.php"); ?>
<?php

$id=$_REQUEST['id'];
$sql1=mysqli_query($con, "select * from camps_safari where id=$id");
$data1=mysqli_fetch_array($sql1);

if($_REQUEST['update'])
{
    $title=$_REQUEST['title'];
    $name=$_REQUEST['name'];
    $photo=$_FILES['photo'];
    $photo_image_name=$photo['name'];
    $photo_tmp_name=$photo['tmp_name'];
    $target="campssafariphoto/$photo_image_name";
    $description= $_REQUEST['description'];
    
   if(mysqli_query($con, "update camps_safari set title='$title',  name='$name', photo='$photo_image_name', description='$description' where id=$id")){
       move_uploaded_file($photo_tmp_name, $target);
       echo mysqli_error($con);
   }
 else {
    echo "Successfully changed !";    
   }
   
}

?>


<div id="rightContent">
    <h3>Camps Safari change</h3>
   
    <form method="post" enctype="multipart/form-data">
        Title:<input type="text" name="title" value="<?php echo $data1['title']; ?>"><br>
        Name:<input type="text" name="name" value="<?php echo $data1['name']; ?>"><br>
        
        Photo:<input type="file" name="photo"><br>
        Description:
<?php
include("ckeditor/ckeditor.php");


$CKEditor = new CKEditor();
$CKEditor->returnOutput = true;
$CKEditor->basePath = 'ckeditor/';
$CKEditor->config['width'] = 600;
$CKEditor->textareaAttributes = array("cols" => 30, "rows" => 5);

$initialValue = "$data[description]";

$code = $CKEditor->editor("description", $initialValue);
echo $code;
?><br>
        <input type="submit" name="update" value="Update">
    </form>

    <div class="clear"></div>


</div>
</body>
</html>