<?php ob_start();
 ?>
<?php include("header.php"); ?>
<?php include("config.php"); ?>
<?php

$id=$_REQUEST['id'];
$sql1=mysqli_query($con, "select * from packages where id=$id");
$data1=mysqli_fetch_array($sql1);

                if(@$_REQUEST['update'])
                            {
                                $name=$_REQUEST['package'];
                                $photo1= $_FILES['photo1']['name'];
                                {
                                    $path='packagephoto/';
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
                                    $path='packagephoto/';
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
                                    $path='packagephoto/';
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
                                    $path='packagephoto/';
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
                               
                               $duration=$_REQUEST['duration'];
							   $destination=$_REQUEST['destination'];
							   $description=$_REQUEST['description'];
                                
                                mysqli_query($con, "UPDATE `packages` SET `package` = '$name',
`photo` = '$photo1',
`photo2` = '$photo2',
`photo3` = '$photo3',
`photo4` = '$photo4',
`duration` = '$duration',
`destination` = '$destination',
`description` = '$description
' WHERE `id` =$id");
                                echo"Product Updation Successful";
                            }
                         
 else {
    echo "Successfully changed !";    
   }

?>


<div id="rightContent">
    <h3>Rooms Change</h3>
   
    <form name="photogalleryform" method="post" enctype="multipart/form-data" onsubmit="return chkValidate()">
        Package:<input type="text" name="package" value="<?php echo $data1['package']; ?>"><br><br>
        Photo:<input type="file" name="photo1"><br><br>
        Photo:<input type="file" name="photo2"><br><br>
        Photo:<input type="file" name="photo3"><br><br>
        Photo:<input type="file" name="photo4"><br><br>
	<!--	Duration:<input type="text" name="duration" value="<?php echo $data1['duration']; ?>"><br><br>
		Destination:<input type="text" name="destination" value="<?php echo $data1['destination']; ?>"><br><br>
      -->  Description:
<?php
include("ckeditor/ckeditor.php");


$CKEditor = new CKEditor();
$CKEditor->returnOutput = true;
$CKEditor->basePath = 'ckeditor/';
$CKEditor->config['width'] = 600;
$CKEditor->textareaAttributes = array("cols" => 30, "rows" => 5);

$initialValue = "$data1[description]";

$code = $CKEditor->editor("description", $initialValue);
echo $code;
?><br>
        <input type="submit" name="update" value="Update">
    </form>

    <div class="clear"></div>


</div>
</body>
</html>