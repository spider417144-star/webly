<?php
@session_start();
error_reporting(E_ALL ^ E_NOTICE);
include("config.php");
$username=$_SESSION['name'];
if($username == "")
{

   header("location:index.php");
}

?>
<?php 
if($_REQUEST['var']=='logout')
{
    session_destroy();
    header("location:index.php");
}

?>
<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from themepixels.com/demo/webpage/quirk/templates/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 26 Oct 2015 06:41:42 GMT -->
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
  <meta name="description" content="">
  <meta name="author" content="">
  <!--<link rel="shortcut icon" href="../images/favicon.png" type="image/png">-->

  <title>Rajasthan Vacations</title>

  <link rel="stylesheet" href="lib/Hover/hover.css">
  <link rel="stylesheet" href="lib/fontawesome/css/font-awesome.css">
  <link rel="stylesheet" href="lib/weather-icons/css/weather-icons.css">
  <link rel="stylesheet" href="lib/ionicons/css/ionicons.css">
  <link rel="stylesheet" href="lib/jquery-toggles/toggles-full.css">
  <link rel="stylesheet" href="lib/morrisjs/morris.css">

  <link rel="stylesheet" href="css/quirk.css">

  <script src="lib/modernizr/modernizr.js"></script>

  <!-- HTML5 shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!--[if lt IE 9]>
  <script src="../lib/html5shiv/html5shiv.js"></script>
  <script src="../lib/respond/respond.src.js"></script>
  <![endif]-->
</head>

<body>

<header>
  <div class="headerpanel" style="background-color:#fff">

    <div class="logopanel" style="background-color:#fff">
      <h2><a href="home.php" style="font-size: 18px;">Rajasthan Vacations</a></h2>
    </div><!-- logopanel -->

    <div class="headerbar">

     

      <?php /*?><div class="searchpanel">
        <div class="input-group">
          <input type="text" class="form-control" placeholder="Search for...">
          <span class="input-group-btn">
            <button class="btn btn-default" type="button"><i class="fa fa-search"></i></button>
          </span>
        </div><!-- input-group -->
      </div><?php */?>

      <div class="header-right">
        <ul class="headermenu">
          
          <li>
            <div class="btn-group">
              <button type="button" class="btn btn-logged" data-toggle="dropdown">
                <img src="../img/logo.png" style="width: 30%;" alt=""/>
                Admin
                <span class="caret"></span>
              </button>
              <ul class="dropdown-menu pull-right">
              <!--  <li><a href="profile.html"><i class="glyphicon glyphicon-user"></i> My Profile</a></li>
				--><li><a href="changepassword.php"><i class="glyphicon glyphicon-user"></i> Change Password</a></li>
                <li><a href="index.php?var=logout"><i class="glyphicon glyphicon-log-out"></i> Log Out</a></li>
              </ul>
            </div>
          </li>
          
        </ul>
      </div><!-- header-right -->
    </div><!-- headerbar -->
  </div><!-- header-->
</header>