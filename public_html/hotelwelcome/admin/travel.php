<?php ob_start();?>
<?php include("header.php"); ?>
<?php 

if($_REQUEST['submit'])
{
    $package=$_REQUEST['package'];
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
	 mysqli_query($con, "INSERT INTO `menu` (`name`, `photo`) VALUES ('$package', '$photo1');");
                                
                            }
if($_REQUEST['edit'])
{
    header("location:travel_edit.php?id=$_REQUEST[edit]");
}
if($_REQUEST['delete'])
{
    $id=$_REQUEST['delete'];
    mysqli_query($con, "delete from menu where id='$id'");
}
?>


<div id="rightContent">
    <h3>menu</h3>
    
    <form method="post" enctype="multipart/form-data">
         Name:<input type="text" name="package">&nbsp;<br><br>
        Photo:<input type="file" name="photo1"><br><br>

 
<input type="submit" name="submit">
        
    </form>
<table width="100%">
    <tr>
        <th>S.No.</th>
        <th>Name</th>
        <th>photo</th>
	<
       
        <th></th>
    </tr>
    <?php 
    $sql_pkg=mysqli_query($con, "select * from menu order by name ASC");
    $count=1;
    while($data_pkg=mysqli_fetch_array($sql_pkg))
    {
    ?>
    <tr>
        <td class="data"><?php echo $count; ?></td>
        <td class="data"><?php echo $data_pkg['name']; ?></td>
        <td class="data"><img src="menu/<?php echo $data_pkg['photo']; ?>" height="70px" width="100px"></td>
		
        
        <td>
            <form method="post">
            <button type="submit" name="edit" value="<?php echo $data_pkg['id']; ?>">Edit</button>
            <button type="submit" name="delete" value="<?php echo $data_pkg['id']; ?>">Delete</button>
            </form>
        </td>
    </tr>
    <?php $count++; } ?>
</table>

<div class="clear"></div>


</div>
</body>
</html>