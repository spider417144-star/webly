<?php
session_start();
ob_start();
include 'config.php';

if(@$_REQUEST['login'])
{
$username=$_REQUEST['username'];
$password=$_REQUEST['password'];
 
$_SESSION['name']=$username;
 
$sql=mysqli_query($con, "select username,password from admin_login where username='$username' and password='$password'");
$data=mysqli_num_rows($sql);
if($data==1)
{
    header("location:home.php");
}
 else
{
     echo"username or password is wrong !";
}
}
?>

<html>
    <head>
        <title>The Park Resort</title>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta http-equiv="Copyright" content="arirusmanto.com">
        <meta name="description" content="Admin MOS Template">
        <meta name="keywords" content="Admin Page">
        <meta name="author" content="Ari Rusmanto">
        <meta name="language" content="Bahasa Indonesia">

        <link rel="shortcut icon" href="stylesheet/img/devil-icon.png"> <!--Pemanggilan gambar favicon-->
        <link rel="stylesheet" type="text/css" href="mos-css/mos-style.css"> <!--pemanggilan file css-->
    </head>

    <body>
       
        <div id="header">
            <div style="width:450px; float:left;">
                <span style="color:#32CE1C; font-size:32px;">The Park Resort</span> 
                
                </form>
            </div>
        </div>
    </body>
</html> <span style="color:#666; font-size:15px;"> ADMIN</span><br>
            </div>
        </div>

        <div id="loginForm">
            <div class="headLoginForm">
                Login Administrator
            </div>
            <div class="fieldLogin">
                <form  method="post"  class="login">
                    <label for="username">Username:</label><br>
                    <input type="text" id="login" name="username" required="" placeholder="Please Enter Username" size="40" title="Username" class="login" /><br>
                    <label for="password">Password:</label><br>
                    <input id="pass" name="password" type="password" required=""  placeholder="Please Enter Password" size="40" title="Password" class="login" /> <br>
                    <input type="submit" class="" value="Login" name="login">
                </form>
            </div>
        </div>
    </body>
</html>