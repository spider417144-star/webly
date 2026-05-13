<?php
session_start();
ob_start();
include 'config.php';

if($_REQUEST['login'])
{
$username=$_REQUEST['username'];
$password=$_REQUEST['password'];
 
$_SESSION['name']=$username;
 
$sql=mysqli_query($con, "select * from tbl_user where username='$username' and password='$password'");
$data=mysqli_num_rows($sql);
if($data>0)
{
    header("location:home.php");
}
else
{
$abc=1;
}
}
?>
<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from themepixels.com/demo/webpage/quirk/templates/signin.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 26 Oct 2015 06:42:38 GMT -->
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
  <meta name="description" content="">
  <meta name="author" content="">
  <!--<link rel="shortcut icon" href="../images/favicon.png" type="image/png">-->

  <title>Admin Panel</title>

  <link rel="stylesheet" href="lib/fontawesome/css/font-awesome.css">

  <link rel="stylesheet" href="css/quirk.css">

  <script src="lib/modernizr/modernizr.js"></script>
  <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!--[if lt IE 9]>
  <script src="../lib/html5shiv/html5shiv.js"></script>
  <script src="../lib/respond/respond.src.js"></script>
  <![endif]-->
</head>

<body class="signwrapper">

  <div class="sign-overlay"></div>
  <div class="signpanel"></div>

  <div class="panel signin" style="background-color:#fff;">
    <div class="panel-heading">
      <img src="../img/logo.png" style="margin-left: 14%;">
      <h4 class="panel-title" style="color:#000000; font-weight:bold;">Rajasthan Vacations</h4>
    </div>
    <div class="panel-body">
      <form action="" name="login" method="post">
        <div class="form-group mb10">
          <div class="input-group">
          
            <input type="text" placeholder="Enter Username" name="username" style="width: 320px;height: 36px;">
          </div>
        </div>
        <div class="form-group nomargin">
          <div class="input-group">
           
            <input type="password" placeholder="Enter Password" name="password" style="width: 320px;height: 36px;">
          </div>
        </div>
		   <div><a href="#" class="forgot"></a></div>                            
       <?php if($abc==1)
	   {
	   ?>
	   
	   <span style="color:red;">username or password is wrong</span> 
	   
	   
	   
	   <?php
	   
	   }
	   ?>
	
        <div class="form-group">
          <input type="submit" class="" value="Login" name="login" style="color: #ffffff;background-color: #259dab;border-color: transparent;   width: 100%;padding: 10px 12px 9px;">
        </div>
      </form>
      <hr class="invisible">
      <!--<div class="form-group">
        <a href="signup.php" class="btn btn-default btn-quirk btn-stroke btn-stroke-thin btn-block btn-sign">Not a member? Sign up now!</a>
      </div>-->
    </div>
  </div><!-- panel -->

</body>

<!-- Mirrored from themepixels.com/demo/webpage/quirk/templates/signin.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 26 Oct 2015 06:42:38 GMT -->
</html>
