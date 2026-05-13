   
<?php ob_start();?>
<?php include("header.php"); ?>
 <?php
 $id=$_REQUEST['id'];
 if($_REQUEST['action']=='approve')
{
    // $id=$_REQUEST['id'];
    mysqli_query($con, "update  feedback set ap='1' where id='$id'"); 
	echo '<script>window.location.href="home.php"</script>';
	//header("location:home.php");
}
 
 //echo"insert into feedback (ap)values('1') where id='$id'";
 if($_REQUEST['action']=='delete')
{
    
    mysqli_query($con, "delete from feedback where id='$id'");
	echo '<script>window.location.href="home.php"</script>';
	//header("location:home.php");
}
 
 ?>


<html>
<body>
 
<div id="rightContent">
    <h3>Feedback</h3>
    
  
<table width="100%">
    <tr>
        <th>S.No.</th>
        <th>Name</th>
        <th>Email</th>
		<th>Photo</th>
        <th>Comment</th>
         
       
        <th></th>
    </tr>
    <?php 
    $sql_fd=mysqli_query($con, "select * from feedback order by name ASC");
    $count=1;
    while($data_fd=mysqli_fetch_array($sql_fd))
    {
    ?>
    <tr>
        <td class="data"><?php echo $count; ?></td>
        <td class="data"><?php echo $data_fd['name']; ?></td>
        <td class="data"><?php echo $data_fd['email']; ?></td>
		<td class="data"><?php echo $data_fd['photo']; ?></td>
        <td class="data"><?php echo $data_fd['comment']; ?></td>
        <td>
            <form method="post">
          <?php /*  <button type="submit" name="approve" value="<?php echo $data_fd['id']; ?>">Approve</button> */ ?>
		  <a href="feedback.php?action=approve&id=<?php echo $data_fd['id']; ?>">Approve</a>
         <?php /*   <button type="submit" name="delete" value="<?php echo $data_fd['id']; ?>">Delete</button> */ ?>
		 <a href="feedback.php?action=delete&id=<?php echo $data_fd['id']; ?>">Delete</a>
            </form>
        </td>
    </tr>
    <?php $count++; } ?>
</table>

<div class="clear"></div>


</div>
</body>
</html>