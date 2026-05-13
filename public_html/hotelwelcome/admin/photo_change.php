<?php include 'header.php';?>

<?php

if($_REQUEST['edit'])
{
    header("location:photo_edit.php?id=$_REQUEST[edit]");
}

?>


<div id="rightContent">
    <h3>Photo change</h3>
    
<table width="100%">
    <tr>
        <th>S.No.</th>
       <th>Topic</th>
        <th>Photo</th>
       
        <th></th>
    </tr>
    <?php 
    $sql_ph=mysqli_query($con, "select * from photo_change");
    $count=1;
    while($data_photo=mysqli_fetch_array($sql_ph))
    {
    ?>
    <tr>
        <td class="data"><?php echo $count; ?></td>
        <td class="data"><?php echo $data_photo['topic']; ?></td>
        <td class="data"><img src="photochange/<?php echo $data_photo['photo']; ?>" height="70" width="100"></td>
        
       
        <td>
            <form method="post">
            <button type="submit" name="edit" value="<?php echo $data_photo['id']; ?>">Edit</button>
            </form></td>
    </tr>
    <?php $count++; } ?>
</table>

<div class="clear"></div>


</div>
</body>
</html>