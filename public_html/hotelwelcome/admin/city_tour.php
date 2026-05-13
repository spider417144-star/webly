<?php ob_start();?>
<?php include("header.php"); ?>
<?php 

if($_REQUEST['submit'])
{
    $name=$_REQUEST['name'];
    $photo=$_FILES['photo'];
    $photo_image_name=$photo['name'];
    $photo_tmp_name=$photo['tmp_name'];
    $target="citytoursphoto/$photo_image_name";
    $description=$_REQUEST['description'];
    
    if(mysqli_query($con, "INSERT INTO `city_tour` (`name` ,`photo`,`description`)VALUES ('$name','$photo_image_name','$description')"))
    {
        move_uploaded_file($photo_tmp_name,$target);
      
    }
}

if($_REQUEST['edit'])
{
    header("location:city_tour_edit.php?id=$_REQUEST[edit]");
}
if($_REQUEST['delete'])
{
    $id=$_REQUEST['delete'];
    mysqli_query($con, "delete from city_tour where id='$id'");
}
?>


<div id="rightContent">
    <h3>Gallery</h3>
    
    <form method="post" enctype="multipart/form-data">
        Name:<input type="text" name="name"><br><br>
        Photo:<input type="file" name="photo"><br><br>

 
<input type="submit" name="submit">
        
    </form>
<table width="100%">
    <tr>
        <th>S.No.</th>
		<th>Name</th>
        <th>photo</th>
      
       
        <th></th>
    </tr>
    <?php 
    $sql_tour=mysqli_query($con, "select * from city_tour order by name ASC");
    $count=1;
    while($data_tour=mysqli_fetch_array($sql_tour))
    {
    ?>
    <tr>
        <td class="data"><?php echo $count; ?></td>
		<td class="data"><?php echo $data_tour['name']; ?></td>
        <td class="data"><img src="citytoursphoto/<?php echo $data_tour['photo']; ?>" height="70px" width="100px"></td>
      <td>
            <form method="post">
            <button type="submit" name="edit" value="<?php echo $data_tour['id']; ?>">Edit</button>
            <button type="submit" name="delete" value="<?php echo $data_tour['id']; ?>">Delete</button>
            </form>
        </td>
    </tr>
    <?php $count++; } ?>
</table>

<div class="clear"></div>


</div>
</body>
</html>