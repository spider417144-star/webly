<?php ob_start();?>
<?php include("header.php"); ?>
<?php 

if($_REQUEST['submit'])
{
    $type=$_REQUEST['type'];
    $name=$_REQUEST['name'];
    $photo=$_FILES['photo'];
    $photo_image_name=$photo['name'];
    $photo_tmp_name=$photo['tmp_name'];
    $target="fairsphoto/$photo_image_name";
    $description=$_REQUEST['description'];
    
    if(mysqli_query($con, "INSERT INTO `fair` (`type` ,`name` ,`photo`,`description`)VALUES ('$type', '$name','$photo_image_name','$description')"))
    {
        move_uploaded_file($photo_tmp_name,$target);
      
    }
}

if($_REQUEST['edit'])
{
    header("location:fairs_edit.php?id=$_REQUEST[edit]");
}
if($_REQUEST['delete'])
{
    $id=$_REQUEST['delete'];
    mysqli_query($con, "delete from fair where id='$id'");
}
?>


<div id="rightContent">
    <h3>Fair-Festival-Shopping</h3>
    
    <form method="post" enctype="multipart/form-data">
        Type:<input type="text" name="type">&nbsp;
        Name:<input type="text" name="name">&nbsp;
        Photo:<input type="file" name="photo"><br><br>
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
 
<input type="submit" name="submit">
        
    </form>
<table width="100%">
    <tr>
        <th>S.No.</th>
        <th>Type</th>
        <th>Name</th>
        <th>photo</th>
        <th>Description</th>
        
       
        <th></th>
    </tr>
    <?php 
    $sql_cmp=mysqli_query($con, "select * from fair order by type ASC");
    $count=1;
    while($data_cmp=mysqli_fetch_array($sql_cmp))
    {
    ?>
    <tr>
        <td class="data"><?php echo $count; ?></td>
        <td class="data"><?php echo $data_cmp['type']; ?></td>
        <td class="data"><?php echo $data_cmp['name']; ?></td>
        <td class="data"><img src="fairsphoto/<?php echo $data_cmp['photo']; ?>" height="70px" width="100px"></td>
        
        <td class="data"><?php echo $data_cmp['description']; ?></td>
        
        <td>
            <form method="post">
            <button type="submit" name="edit" value="<?php echo $data_cmp['id']; ?>">Edit</button>
            <button type="submit" name="delete" value="<?php echo $data_cmp['id']; ?>">Delete</button>
            </form>
        </td>
    </tr>
    <?php $count++; } ?>
</table>

<div class="clear"></div>


</div>
</body>
</html>