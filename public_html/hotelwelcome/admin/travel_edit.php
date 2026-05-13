<?php ob_start();
 ?>
<?php include("header.php"); ?>
<?php include("config.php"); ?>
<?php

$id=$_REQUEST['id'];
$sql1=mysqli_query($con, "select * from menu where id=$id");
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
                                
                                mysqli_query($con, "UPDATE `menu` SET `package` = '$name',`photo` = '$photo1', WHERE `id` =$id");
                                echo"Product Updation Successful";
                            }
                         
 else {
    echo "Successfully changed !";    
   }

?>


<div id="rightContent">
    <h3>Menu</h3>
   
    <form name="photogalleryform" method="post" enctype="multipart/form-data" onsubmit="return chkValidate()">
        Name:<input type="text" name="package" value="<?php echo $data1['package']; ?>"><br><br>
        Photo:<input type="file" name="photo1"><br><br>
  
        <input type="submit" name="update" value="Update">
    </form>

    <div class="clear"></div>


</div>
</body>
</html>