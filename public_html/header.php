<?php include("admin/config.php");
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$base_path = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if ($base_path === '/') {
 $base_path = '';
}
$urlset = $scheme.'://'.$_SERVER['HTTP_HOST'].$base_path.'/';

?>
<!DOCTYPE html>
<html class="load-full-screen">
<!-- Mirrored from limpidthemes.com/Themeforest/cruise-demo/light/holiday-index-2.html by HTTrack Website Copier/3.x [XR&CO'2014], Tue, 15 Mar 2016 10:51:19 GMT -->
<head>
	
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta name="description" content="">
	<meta name="author" content="LimpidThemes">
	
	<title>Rajasthan Vacations, Wonderful Rajasthan, Rajasthan Forts, Rajasthan Wildlife Sanctuaries, Golden Triangle Tour, Exclusive Tours Of Rajasthan, Rajasthan Desert Tour, Rajasthan Forts And Palaces Tour, Rajasthan Heritage Tour, Rajasthan Luxury Tour, Rajasthan Spiritual Tour, Rajasthan Wildlife Tour, Rajasthan Tour Packages, Rajasthan Cultural Tour, Royal Rajasthan Tour, Tour Packages Of Rajasthan, Rajasthan Hotels Booking</title>
	
    <!-- STYLES -->
	<link href="<?php echo $urlset?>assets/css/animate.min.css" rel="stylesheet">
	<link href="<?php echo $urlset?>assets/css/magnific-popup.css" rel="stylesheet">
	<link href="<?php echo $urlset?>assets/css/bootstrap-select.min.css" rel="stylesheet">
	<link href="<?php echo $urlset?>assets/css/owl.carousel.css" rel="stylesheet">
	<link href="<?php echo $urlset?>assets/css/owl-carousel-theme.css" rel="stylesheet">
    <link href="<?php echo $urlset?>assets/css/bootstrap.min.css" rel="stylesheet" media="screen">
	<link href="<?php echo $urlset?>assets/css/flexslider.css" rel="stylesheet" media="screen">
	<link href="<?php echo $urlset?>assets/css/style.css" rel="stylesheet" media="screen">
	<link href="<?php echo $urlset?>css/styles.css" rel="stylesheet" media="screen">
<link rel="stylesheet" href="<?php echo $urlset?>css/translateelement.css" />
<link rel="shortcut icon" href="<?php echo $urlset?>img/favicon.png" type="image/x-icon">
<script type="text/javascript">var switchTo5x=true;</script>
<script type="text/javascript" src="http://w.sharethis.com/button/buttons.js"></script>
<script type="text/javascript">stLight.options({publisher: "bf2c8bbf-36f8-4aea-aabc-c5592171da7b", doNotHash: false, doNotCopy: false, hashAddressBar: false});</script>
<script>
var isNS = (navigator.appName == "Netscape") ? 1 : 0;

if(navigator.appName == "Netscape") document.captureEvents(Event.MOUSEDOWN||Event.MOUSEUP);

function mischandler(){
return false;
}

function mousehandler(e){
var myevent = (isNS) ? e : event;
var eventbutton = (isNS) ? myevent.which : myevent.button;
if((eventbutton==2)||(eventbutton==3)) return false;
}
document.oncontextmenu = mischandler;
document.onmousedown = mousehandler;
document.onmouseup = mousehandler;

</script>
	 <script type="text/javascript" src="<?php echo $urlset?>assets/js/jquery.min.js"></script>
    <script type="text/javascript">
        function googleTranslateElementInit() {
            new google.translate.TranslateElement({ pageLanguage: "en" }, "google_translate_element");
        };

        $(function () {
            $(".loadMore").click(function () {
                $("<p/>", {
                    text: "This is some injected text that will not be translated."
                }).appendTo($(".destination"));
            });
            $.getScript("<?php echo $urlset?>css/element.js");
        });
    </script>
	<!-- LIGHT -->
	
	<link href="<?php echo $urlset?>assets/font-awesome/css/font-awesome.min.css" rel="stylesheet">
	
	<link href="<?php echo $urlset?>assets/css/light.css" rel="stylesheet" media="screen">
	
	<link href='http://fonts.googleapis.com/css?family=Open+Sans:400,800,700,600' rel='stylesheet' type='text/css'>

</head>
<body class="load-full-screen">
<?php include'admin/config.php'?>
<!-- BEGIN: PRELOADER -->
<div id="loader" class="load-full-screen">

	<div class="loading-animation">
		<img src="<?php echo $urlset?>img/loader.png">
		<!--<span><i class="fa fa-bed"></i></span>
		<span><i class="fa fa-ship"></i></span>
		<span><i class="fa fa-suitcase"></i></span>-->
	</div>
</div>

	<div class="row transparent-menu" style="background: #00adef;margin-bottom: -16px;">
		<div class="container clear-padding">
			<!-- BEGIN: HEADER -->
			<div class="navbar-wrapper">
				<div class="navbar navbar-default" role="navigation">
					<!-- BEGIN: NAV-CONTAINER -->
					<div class="nav-container">
						<div class="navbar-header">
							<!-- BEGIN: TOGGLE BUTTON (RESPONSIVE)-->
							<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse" style="float:left;">
								<span class="sr-only">Toggle navigation</span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
							</button>
							
							<!-- BEGIN: LOGO -->
				
					<a href="#" class="transition-effect" style="color:#fff!important;"><i class="fa fa-envelope-o"></i> booking@rajasthanvacations.com</a>
						</div>
						
						<!-- BEGIN: NAVIGATION -->       
						<div class="navbar-collapse collapse">
							<ul class="nav navbar-nav navbar-right" style="float: left!important;margin-left: 25px;margin-top: -14px;">
							
								<li class="dropdown">
									<a class="transition-effect dropdown-toggle" href="<?php echo $urlset?>wildlife-tours" style="color:#fff!important;">WILD LIFE TOURS </a>
									
								</li>
								<li class="dropdown">
									<a class="transition-effect dropdown-toggle" href="<?php echo $urlset?>theme-tours" style="color:#fff!important;">THEME TOURS</a>
							
								</li>
								<li class="dropdown">
									<a class="transition-effect dropdown-toggle" href="<?php echo $urlset?>rural-tours" style="color:#fff!important;">RURAL TOURS</a>
								
								</li>
								
							
								<li class="dropdown">
									<a class="transition-effect dropdown-toggle" href="<?php echo $urlset?>heritage-tours"  style="color:#fff!important;"> HERITAGE TOURS </a>
								
								</li>
								<li class="dropdown">
									<a class="transition-effect dropdown-toggle" href="<?php echo $urlset?>spiritual-tours"  style="color:#fff!important;"> SPIRITUAL TOURS </a>
								
								</li>
								<li><a class="transition-effect dropdown-toggle" href="<?php echo $urlset?>feedback"  style="color:#fff!important;"> FEEDBACK </a></li>
								<li>&nbsp;</li>
								<li>&nbsp;</li>
							</ul>
			
						</div>
					<div class="amit" style="position:absolute!important;right:40px;">	<div id="google_translate_element"></div></div>	
					<div class="amit" style="top:55px;">	<button type="submit" class="btn btn-default submit-review" data-toggle="modal" data-target="#myModal">Quick Enquiry</button></div>

<div class="amit" style="top:100px;">	<a href="<?php echo $urlset?>booknow" style="color: rgb(255, 255, 255);background: rgb(242, 103, 107) none repeat scroll 0% 0%;padding: 3px 30px 6px 16px;font-weight: bold;">Book Now</a></div>
					
						<!-- END: NAVIGA TION -->
					</div>
					<!--END: NAV-CONTAINER -->
				</div>
			</div>
			<!-- END: HEADER -->
		</div>
	</div>
	<div class="row transparent-menu">
		<div class="container clear-padding">
			<!-- BEGIN: HEADER -->
			<div class="navbar-wrapper">
				<div class="navbar navbar-default" role="navigation">
					<!-- BEGIN: NAV-CONTAINER -->
					<div class="nav-container">
						<div class="navbar-header">
							<!-- BEGIN: TOGGLE BUTTON (RESPONSIVE)-->
							<button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
								<span class="sr-only">Toggle navigation</span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
								<span class="icon-bar"></span>
							</button>
							
							<!-- BEGIN: LOGO -->
							<a href="<?php echo $urlset?>rajasthanvacations">
							<img src="<?php echo $urlset?>img/logo.png">
							</a>
						</div>
						
						<!-- BEGIN: NAVIGATION -->       
						<div class="navbar-collapse collapse">
							<ul class="nav navbar-nav navbar-right" style="margin-top: 52px;">
								<li class="dropdown">
							<a href="<?php echo $urlset?>rajasthanvacations">
									 HOME </a>
								</li>
								<li class="dropdown">
									<a class="transition-effect dropdown-toggle" href="<?php echo $urlset?>aboutus" data-toggle=""> ABOUT US <i class="fa fa-caret-down"></i></a>
									<ul class="dropdown-menu">
									<?php
									$sqla=mysqli_query($con, "select * from vacation");
									while($rowa=mysqli_fetch_array($sqla)){
									
									 ?>
	<li><a href="<?php echo $urlset;?>rajasthan-vacations.php?metatitle=<?php echo $rowa['metatitle'];?>" class="transition-effect"><?php echo $rowa['naam'];?></a></li>
								<?php }?>
								</ul>
								</li>
								<li class="dropdown">
									<a class="transition-effect dropdown-toggle" href="<?php echo $urlset?>rajasthan-tours">RAJASTHAN TOURS<i class="fa fa-caret-down"></i></a>
									<ul class="dropdown-menu">
									<?php
									$sqlaa=mysqli_query($con, "select * from dropdown group by naam");
									while($rowaa=mysqli_fetch_array($sqlaa)){
									
									 ?>
		<li><a href="<?php echo $urlset;?>rajasthan.php?metatitle=<?php echo $rowaa['metatitle'];?>" class="transition-effect"><?php echo $rowaa['naam'];?></a></li>
								<?php }?>
								</ul>
							
								</li>
								<li class="dropdown">
									<a class="transition-effect dropdown-toggle" href="<?php echo $urlset?>india-tours">INDIA TOURS</a>
								
								</li>
								
							
								<li class="dropdown">
									<a class="transition-effect dropdown-toggle" href="<?php echo $urlset?>services"> SERVICES </a>
								
								</li>
								<li class="dropdown">
									<a class="transition-effect dropdown-toggle" href="<?php echo $urlset?>camps-safari"> CAMPS & SAFARIS </a>
								
								</li>
								<li class="dropdown">
									<a class="transition-effect dropdown-toggle" href="#" data-toggle="dropdown"> FLEETS <i class="fa fa-caret-down"></i></a>
									<ul class="dropdown-menu">
									<?php
									$sql=mysqli_query($con, "select * from fleetlist");
									while($row=mysqli_fetch_array($sql)){
									
									 ?>
										<li><a href="<?php echo $urlset?>fleets.php?title=<?php echo $row['title']?>" class="transition-effect"><?php echo $row['name']?></a></li>
										
										<?php }?>
									</ul>
								</li>
									<?php
									$sql7=mysqli_query($con, "select * from blog");
									$row7=mysqli_fetch_array($sql7);
									
									 ?>
	<li><a class="transition-effect" href="<?php echo $urlset?>blog.php?metatitle=<?php echo $row7['metatitle'];?>"> BLOG</a></li>
									<li class="dropdown">
									<a class="transition-effect dropdown-toggle" href="#" data-toggle="dropdown"> QUICK LINKS <i class="fa fa-caret-down"></i></a>
									<ul class="dropdown-menu">
									
		<li><a href="<?php echo $urlset?>distance-chart" class="transition-effect">Distance Chart</a></li>
			<li><a href="<?php echo $urlset?>testimonial" class="transition-effect">Testimonials</a></li>							
				<li><a href="<?php echo $urlset?>media" class="transition-effect">Media </a></li>						
				<li><a href="<?php echo $urlset?>event" class="transition-effect">Events & Conferance</a></li>					</ul>
								</li>
									<li><a class="transition-effect" href="<?php echo $urlset?>contactus"> CONTACT</a></li>
							</ul>
						</div>
						<!-- END: NAVIGATION -->
					</div>
					<!--END: NAV-CONTAINER -->
				</div>
			</div>
			<!-- END: HEADER -->
		</div>
	</div>
	<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      
      <div class="modal-body">
	  <div class="row">
		
     
		
			<div class="col-md-7 col-sm-7 contact-form">
				<div class="col-md-12">
					<h2>Quick Enquiry</h2>
					<h5>Drop Us a Message</h5>
				</div>
				<form >
					<div class="col-md-12 col-sm-12">
						<input type="text" name="name" required class="form-control" placeholder="Your Name">
					</div>
					<div class="col-md-12 col-sm-12">
						<input type="email" name="email" required class="form-control" placeholder="Your Email">
					</div>
					<div class="clearfix"></div>
					<div class="col-md-12">
						<input type="text" name="message-title" required class="form-control" placeholder="Message Title">
					</div>
					<div class="clearfix"></div>
					<div class="col-md-12">
						<textarea class="form-control" rows="5" id="comment" placeholder="Your Message"></textarea>
					</div>
					<div class="clearfix"></div>
					<div class="text-center">
						<button type="submit" class="btn btn-default submit-review">SUBMIT</button>
					</div>
				</form>
			</div>
			
			<div class="col-md-5 col-sm-5 contact-form">
				<div class="col-md-12">
					<h2>&nbsp;</h2>
					<h5>&nbsp;</h5>
				</div>
		<div class="col-md-4">
		<img src="<?php echo $urlset?>img/logo.png">
		</div>
			</div>
		
		</div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
