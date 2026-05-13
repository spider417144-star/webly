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
<html>
    <head>
        <title>The Park Resort | ADMIN</title>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <meta http-equiv="Copyright" content="arirusmanto.com">
        <meta name="description" content="">
        <meta name="keywords" content="">
        <meta name="" content="">
        <meta name="" content="">

        <link rel="shortcut icon" href="stylesheet/img/devil-icon.png"> <!--Pemanggilan gambar favicon-->
        <link rel="stylesheet" type="text/css" href="mos-css/mos-style.css"> <!--pemanggilan file css-->
        <link href="fevicon.gif" rel="icon" type="image/x-icon" />
    </head>

    <body>
        <div id="header">
            <div class="inHeader">
                <div style="width:450px; float:left;">
                    <span style="color:#ffffff; font-size:28px;">The Park Resort</span> 
                    <span style="color:#81E4ED; font-size:12px;"><?php echo $username; ?></span><br>
                </div>
                <div class="mosAdmin">

                    <a href="admin.php">The Park Resort Website</a> |  <a href="index.php?var=logout">Logout</a>
                </div>
                <div class="clear"></div>
            </div>
        </div>

        <div id="wrapper">
            <div id="leftBar">
                <ul>
                    <li><a href="home.php">Dashboard</a></li>
                    <li><a href="admin.php">Admin</a></li>
                    <li><a href="text_change.php">Text_Change</a></li>
                    <li><a href="banner.php">Banner</a></li>
                    <li><a href="photo_change.php">Photo_Change</a></li>
                    <li><a href="feedback.php">Feedback</a></li>
                    <li><a href="package.php">Rooms</a></li>
                     <li><a href="travel.php">Menu</a></li>
                    <li><a href="special_tours.php">Home page</a></li>
                    <li><a href="services.php">PlacesInterest</a></li>
                    <li><a href="city_tour.php">Gallery</a></li>
                   
                </ul>
            </div>