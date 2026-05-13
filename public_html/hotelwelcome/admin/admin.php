<?php include("header.php"); ?>
<?php

$sql=mysqli_query($con, "select username,password from admin_login where username='$username'");
$data=mysqli_fetch_array($sql);

if($_REQUEST['update'])
{
    $user=$_REQUEST['user'];
    $opw=$_REQUEST['opw'];
    $npw=$_REQUEST['npw'];
    if($opw==$data[password])
    {
        mysqli_query($con, "update admin_login set username='$user',password='$npw'");
        session_unset($username);
        $_SESSION['name']=$user;
                echo "Admin Updated !";

    }
    else
    {
        echo "old password is wrong !";
    }
}

?>


<div id="rightContent">
    <h3>Admin</h3>
    <form method="post">
User Name:<input type="text" name="user" required  value="<?php echo $data['username']; ?>"><br>
Old Password:<input type="password" name="opw" required><br>
New Password:<input type="password" name="npw" required><br></br>
<input type="submit" value="Update" name="update">

</form>
<div class="clear"></div>


</div>
<div class="clear"></div>


</div>
</body>
</html>