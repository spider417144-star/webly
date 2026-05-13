<?php ob_start();
 ?>
<?php include("header.php"); ?>
<?php include("config.php"); ?>
<?php

$id=$_REQUEST['id'];
$sql=mysqli_query($con, "select description,topic from text_change where id=$id");
$data=mysqli_fetch_array($sql);

if($_REQUEST['save'])
{
   $description= $_REQUEST['description'];
   
   if(mysqli_query($con, "update text_change set description='$description' where id=$id")){
       echo mysqli_error($con);
   }
 else {
    echo "Text Successfully changed !";    
   }
   
}

?>


<div id="rightContent">
    <h3>Change Text</h3>
    <h4><?php echo ucfirst($data['topic']);?></h4>
    <form method="post" enctype="multipart/form-data">
      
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
        <input type="submit" name="save" value="Update">
    </form>

    <div class="clear"></div>


</div>
</body>
</html>