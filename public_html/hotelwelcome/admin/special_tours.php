<?php ob_start();?>
<?php include("header.php"); ?>
<?php
                            if(@$_REQUEST['insert'])
                            {
                                $name=$_REQUEST['name'];
                                $photo1= $_FILES['photo1']['name'];
                                {
                                    $path='specialtoursphoto/';
                                    if(($_FILES['photo1']['type'] == 'image/jpeg' || 'image/png'))
                                    {
                                	if($_FILES['photo1']['size'] < 10000000)
                                        {
                                	move_uploaded_file($_FILES['photo1']['tmp_name'], $path.$_FILES['photo1']['name']);
                                	$_FILES['photo1']['name'].' has been uploaded.\n';
                                        }
                                    else
                                    {
                                        echo 'The uploaded file size greater than 10Mb. Failed to upload the file.';
                                    }
                                    }
		
                                    else
                                    {
                                    echo 'The uploaded file is not in mpeg format. Failed to upload the file.';
                               }	
                               }
                               $photo2= $_FILES['photo2']['name'];
                                {
                                    $path='specialtoursphoto/';
                                    if(($_FILES['photo2']['type'] == 'image/jpeg' || 'image/png'))
                                    {
                                	if($_FILES['photo2']['size'] < 10000000)
                                        {
                                	move_uploaded_file($_FILES['photo2']['tmp_name'], $path.$_FILES['photo2']['name']);
                                	$_FILES['photo2']['name'].' has been uploaded.\n';
                                        }
                                    else
                                    {
                                        echo 'The uploaded file size greater than 10Mb. Failed to upload the file.';
                                    }
                                    }
		
                                    else
                                    {
                                    echo 'The uploaded file is not in mpeg format. Failed to upload the file.';
                               }	
                               }
                               $photo3= $_FILES['photo3']['name'];
                                {
                                    $path='specialtoursphoto/';
                                    if(($_FILES['photo3']['type'] == 'image/jpeg' || 'image/png'))
                                    {
                                	if($_FILES['photo3']['size'] < 10000000)
                                        {
                                	move_uploaded_file($_FILES['photo3']['tmp_name'], $path.$_FILES['photo3']['name']);
                                	$_FILES['photo3']['name'].' has been uploaded.\n';
                                        }
                                    else
                                    {
                                        echo 'The uploaded file size greater than 10Mb. Failed to upload the file.';
                                    }
                                    }
		
                                    else
                                    {
                                    echo 'The uploaded file is not in mpeg format. Failed to upload the file.';
                               }	
                               }
                               $photo4= $_FILES['photo4']['name'];
                                {
                                    $path='specialtoursphoto/';
                                    if(($_FILES['photo4']['type'] == 'image/jpeg' || 'image/png'))
                                    {
                                	if($_FILES['photo4']['size'] < 10000000)
                                        {
                                	move_uploaded_file($_FILES['photo4']['tmp_name'], $path.$_FILES['photo4']['name']);
                                	$_FILES['photo4']['name'].' has been uploaded.\n';
                                        }
                                    else
                                    {
                                        echo 'The uploaded file size greater than 10Mb. Failed to upload the file.';
                                    }
                                    }
		
                                    else
                                    {
                                    echo 'The uploaded file is not in mpeg format. Failed to upload the file.';
                               }	
                               }
                               
                              $description=$_REQUEST['description'];
                               
  mysqli_query($con, "INSERT INTO `special_tours` (`name`, `photo`, `photo2`, `photo3`, `photo4`, `description`) VALUES ('$name', '$photo1', '$photo2', '$photo3', '$photo4', '$description');");
                                
                            }
if($_REQUEST['edit'])
{
    header("location:special_tours_edit.php?id=$_REQUEST[edit]");
}
if($_REQUEST['delete'])
{
    $id=$_REQUEST['delete'];
    mysqli_query($con, "delete from special_tours where id='$id'");
}
?>


<div id="rightContent">
    <h3>Home Page </h3>
    
    <?php /*?><form name="photogalleryform1" method="post" enctype="multipart/form-data" onsubmit="return chkValidate1()">
        Name:<input type="text" name="name">&nbsp;<br><br>
        Photo:<input type="file" name="photo1"><br><br>
        Photo2:<input type="file" name="photo2"><br><br>
        Photo3:<input type="file" name="photo3"><br><br>
        <!--Photo:<input type="file" name="photo4">--><br><br>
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
 
<input type="submit" name="insert">
        
    </form><?php */?>
<table width="100%">
    <tr>
        <th>S.No.</th>
        <th>Name</th>
        <th>photo</th>
        <th>photo2</th>
        <th>photo3</th>
        <!--<th>photo4</th>-->
        <th>Description</th>
        
       
        <th></th>
    </tr>
    <?php 
    $sql_cmp=mysqli_query($con, "select * from special_tours order by name ASC");
    $count=1;
    while($data_cmp=mysqli_fetch_array($sql_cmp))
    {
    ?>
    <tr>
        <td class="data"><?php echo $count; ?></td>
        <td class="data"><?php echo $data_cmp['name']; ?></td>
        <td class="data"><img src="specialtoursphoto/<?php echo $data_cmp['photo']; ?>" height="70px" width="100px"></td>
        <td class="data"><img src="specialtoursphoto/<?php echo $data_cmp['photo2']; ?>" height="70px" width="100px"></td>
        <td class="data"><img src="specialtoursphoto/<?php echo $data_cmp['photo3']; ?>" height="70px" width="100px"></td>
        <!--<td class="data"><img src="specialtoursphoto/<?php echo $data_cmp['photo4']; ?>" height="70px" width="100px"></td>-->
        <td class="data"><?php echo $data_cmp['description']; ?></td>
        
        <td>
            <form method="post">
            <button type="submit" name="edit" value="<?php echo $data_cmp['id']; ?>">Edit</button>
           <!-- <button type="submit" name="delete" value="<?php echo $data_cmp['id']; ?>">Delete</button>-->
            </form>
        </td>
    </tr>
    <?php $count++; } ?>
</table>

<div class="clear"></div>


</div>
</body>
</html>