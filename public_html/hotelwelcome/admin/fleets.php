<?php ob_start();?>
<?php include("header.php"); ?>
<?php 

if($_REQUEST['submit'])
{
    $type=$_REQUEST['type'];
    $car=$_REQUEST['car'];
    $photo=$_FILES['photo'];
    $photo_image_name=$photo['name'];
    $photo_tmp_name=$photo['tmp_name'];
    $target="fleetsphoto/$photo_image_name";
    $seating=$_REQUEST['seating'];
    $air=$_REQUEST['air'];
    $manufacturer=$_REQUEST['manufacturer'];
    
    if(mysqli_query($con, "INSERT INTO `fleets` (`type` ,`car` ,`photo`,`seating` ,`air` ,`manufacturer`)VALUES ('$type','$car','$photo_image_name','$seating','$air','$manufacturer')"))
    {
        move_uploaded_file($photo_tmp_name,$target);
      
    }
}

if($_REQUEST['edit'])
{
    header("location:fleets_edit.php?id=$_REQUEST[edit]");
}
if($_REQUEST['delete'])
{
    $id=$_REQUEST['delete'];
    mysqli_query($con, "delete from fleets where id='$id'");
}
?>


<div id="rightContent">
    <h3>Fleets</h3>
    
    <form method="post" enctype="multipart/form-data">
        Type:<input type="text" name="type">
        Car:<input type="text" name="car">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        Photo:<input type="file" name="photo"><br><br>
        Seating:<input type="text" name="seating">&nbsp;&nbsp;
        Air Conditioned:<input type="text" name="air"><br><br>
        Manufacturer:<input type="text" name="manufacturer">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
        
 
<input type="submit" name="submit">
        
    </form>
<table width="100%">
    <tr>
        <th>S.No.</th>
        <th>Type</th>
        <th>Car</th>
        <th>photo</th>
        <th>Seating</th>
        <th>Air Conditioned</th>
        <th>Manufacturer</th>
        
       
        <th></th>
    </tr>
    <?php 
    $sql_flt=mysqli_query($con, "select * from fleets order by type ASC");
    $count=1;
    while($data_flt=mysqli_fetch_array($sql_flt))
    {
    ?>
    <tr>
        <td class="data"><?php echo $count; ?></td>
        <td class="data"><?php echo $data_flt['type']; ?></td>
        <td class="data"><?php echo $data_flt['car']; ?></td>
        <td class="data"><img src="fleetsphoto/<?php echo $data_flt['photo']; ?>" height="70px" width="100px"></td>
        <td class="data"><?php echo $data_flt['seating']; ?></td>
        <td class="data"><?php echo $data_flt['air']; ?></td>
        <td class="data"><?php echo $data_flt['manufacturer']; ?></td>
        
        <td>
            <form method="post">
            <button type="submit" name="edit" value="<?php echo $data_flt['id']; ?>">Edit</button>
            <button type="submit" name="delete" value="<?php echo $data_flt['id']; ?>">Delete</button>
            </form>
        </td>
    </tr>
    <?php $count++; } ?>
</table>

<div class="clear"></div>


</div>
</body>
</html>