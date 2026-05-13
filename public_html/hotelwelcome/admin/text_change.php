<?php ob_start();?>
<?php include("header.php"); ?>
<?php 

if($_REQUEST['edit'])
{
    header("location:text_edit.php?id=$_REQUEST[edit]");
}

?>


<div id="rightContent">
    <h3>Text Change</h3>
<table width="100%">
    <tr>
        <th>S.No.</th>
        <th>Topic</th>
        <th>Description</th>
        <th></th>
    </tr>
    <?php 
    $sql_text=mysqli_query($con, "select * from text_change order by topic ASC");
    $count=1;
    while($data_text=mysqli_fetch_array($sql_text))
    {
    ?>
    <tr>
        <td class="data"><?php echo $count; ?></td>
        <td class="data"><?php echo $data_text['topic']; ?></td>
         <td class="data"><?php echo $data_text['description']; ?></td>
        <td><form method="post">
            <button type="submit" name="edit" value="<?php echo $data_text['id']; ?>">Edit</button></form></td>
    </tr>
    <?php $count++; } ?>
</table>

<div class="clear"></div>


</div>
</body>
</html>