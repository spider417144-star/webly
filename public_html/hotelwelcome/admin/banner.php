<?php include 'header.php';?>

<?php
if($_REQUEST['upload'])
{
    $name=$_REQUEST['name'];
    $photo=$_FILES['photo'];
    $photo_image_name=$photo['name'];
    $photo_tmp_name=$photo['tmp_name'];
    $target="banner/$photo_image_name";
    if(mysqli_query($con, "insert into banner(name,photo) values ('$name','$photo_image_name')"))
    {
    move_uploaded_file($photo_tmp_name,$target);
    }
}
if($_REQUEST['delete'])
{
    mysqli_query($con, "delete from banner where id=$_REQUEST[delete]");
    echo "photo deleted !";
    
}
?>


<div id="rightContent">
    <h3>Banner</h3>
    <form method="post" enctype="multipart/form-data">
        Name:<input type="text" name="name">
    Upload New Image:<input type="file" name="photo">
    <input type="submit" name="upload" value="Upload">
    </form>
<table width="100%">
    <tr>
        <th>S.No.</th>
       <th>Name</th>
        <th>Photo</th>
       
        <th></th>
    </tr>
    <?php 
    $sql_banner=mysqli_query($con, "select * from banner");
    $count=1;
    while($data_banner=mysqli_fetch_array($sql_banner))
    {
    ?>
    <tr>
        <td class="data"><?php echo $count; ?></td>
       <td class="data"><?php echo $data_banner['name']; ?></td>
        <td class="data"><img src="banner/<?php echo $data_banner['photo']; ?>" height="70" width="100"></td>
       
        <td>
            <form method="post">
            <button type="submit" name="delete" value="<?php echo $data_banner['id']; ?>">Delete</button>
            </form></td>
    </tr>
    <?php $count++; } ?>
</table>

<div class="clear"></div>


</div>
</body>
</html>