<?php ob_start();?>
<?php include("header.php"); ?>
<?php 

if($_REQUEST['submit'])
{
    $package=$_REQUEST['package'];
    $photo=$_FILES['photo'];
    $photo_image_name=$photo['name'];
    $photo_tmp_name=$photo['tmp_name'];
    $target="zonephoto/$photo_image_name";
    $tour=$_REQUEST['tour'];
    $tour1=$_REQUEST['tour1'];
	$tour2=$_REQUEST['tour2'];
	$tour3=$_REQUEST['tour3'];
    $description=$_REQUEST['description'];
    
    if(mysqli_query($con, "INSERT INTO `zone` (`package` ,`photo`,`tour` ,`tour1`, `tour2`, `tour3` ,`description`)VALUES ('$package','$photo_image_name','$tour','$tour1' ,'$tour2' ,'$tour3','$description')"))
    {
        move_uploaded_file($photo_tmp_name,$target);
      
    }
}

if($_REQUEST['edit'])
{
    header("location:package_edit.php?id=$_REQUEST[edit]");
}
if($_REQUEST['delete'])
{
    $id=$_REQUEST['delete'];
    mysqli_query($con, "delete from zone where id='$id'");
}
?>


<div id="rightContent">
    <h3>Packages</h3>
    
    <form method="post" enctype="multipart/form-data">
        Package:<input type="text" name="package">&nbsp;
        Photo:<input type="file" name="photo"><br><br>
        Tour:<input type="text" name="tour">
        Tour1:<input type="text" name="tour1"><br>
        Tour2:<input type="text" name="tour2"><br>
        Tour3:<input type="text" name="tour3"><br>
   <br>
 
<input type="submit" name="submit">
        
    </form>
<table width="100%">
    <tr>
        <th>S.No.</th>
        <th>Package</th>
        <th>photo</th>
        <th>Tour</th>
        <th>Tour1</th>
        <th>Tour2</th>
        <th>Tour3</th>
        
        
       
        <th></th>
    </tr>
    <?php 
    $sql_pkg=mysqli_query($con, "select * from zone order by package ASC");
    $count=1;
    while($data_pkg=mysqli_fetch_array($sql_pkg))
    {
    ?>
    <tr>
        <td class="data"><?php echo $count; ?></td>
        <td class="data"><?php echo $data_pkg['package']; ?></td>
        <td class="data"><img src="zonephoto//<?php echo $data_pkg['photo']; ?>" height="70px" width="100px"></td>
        <td class="data"><?php echo $data_pkg['tour']; ?></td>
        <td class="data"><?php echo $data_pkg['tour1']; ?></td>
        <td class="data"><?php echo $data_pkg['tour2']; ?></td>
        <td class="data"><?php echo $data_pkg['tour3']; ?></td>
        
        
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