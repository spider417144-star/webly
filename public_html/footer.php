<!-- START: FOOTER -->
<?php include'admin/config.php'?>
<div class="space" style="border:1px solid #00adef; display:flex; margin:0px;"></div>
<section id="footer">
	<footer>
		<div class="row sm-footer">
			<div class="container clear-padding">
				<div class="col-md-3 col-sm-6 footer-about-box">
					<h4>LIKE US ON FACEBOOK</h4>
					<p><div id="fb-root"></div>
<script>(function(d, s, id) {
  var js, fjs = d.getElementsByTagName(s)[0];
  if (d.getElementById(id)) return;
  js = d.createElement(s); js.id = id;
  js.src = "//connect.facebook.net/en_US/sdk.js#xfbml=1&version=v2.6";
  fjs.parentNode.insertBefore(js, fjs);
}(document, 'script', 'facebook-jssdk'));</script>

<div class="fb-page" data-href="https://www.facebook.com/Rajasthan-Vacations-246383555743105/?skip_nax_wizard=true" data-tabs="timeline" data-width="350" data-height="250" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true"><blockquote cite="https://www.facebook.com/Rajasthan-Vacations-246383555743105/?skip_nax_wizard=true" class="fb-xfbml-parse-ignore"><a href="https://www.facebook.com/Rajasthan-Vacations-246383555743105/?skip_nax_wizard=true">Rajasthan Vacations</a></blockquote></div>
</p>
				</div>
				<div class="col-md-3 col-sm-6 contact-box">
					<h4>CONTACT US</h4>
								<?php
$row=mysqli_query($con, "select * from text_change where topic='address'");
$sql=mysqli_fetch_array($row);
?>
					<p> <?php echo $sql['description']?></p>
												<?php
$row1=mysqli_query($con, "select * from text_change where topic='emailid'");
$sql1=mysqli_fetch_array($row1);
?>
					<p> <?php echo $sql1['description']?></p>
																	<?php
$row12=mysqli_query($con, "select * from text_change where topic='phone'");
$sql12=mysqli_fetch_array($row12);
?>
					<p><?php echo $sql12['description']?></p>
					<p class="social-media">
						<a href="#"><i class="fa fa-facebook"></i></a>
						<a href="#"><i class="fa fa-twitter"></i></a>
						<a href="#"><i class="fa fa-google-plus"></i></a>
						<a href="#"><i class="fa fa-pinterest"></i></a>
						<a href="#"><i class="fa fa-instagram"></i></a>
					</p>
				</div>
				<div class="clearfix visible-sm-block"></div>
				<div class="col-md-3 col-sm-6 footer-gallery">
					<h4>FIND US</h4>
				<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3557.647448422808!2d75.73923431470106!3d26.91468176648536!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396db361bff54699%3A0x34534f3f8d3c6e9c!2sC-13%2C+Vaishali+Marg%2C+Block+C%2C+Vaishali+Nagar%2C+Jaipur%2C+Rajasthan+302032!5e0!3m2!1sen!2sin!4v1462198537243" width="250" height="200" frameborder="0" style="border:0" allowfullscreen></iframe>
				</div>
				<div class="col-md-3 col-sm-6 footer-subscribe">
					<h4>SUBSCRIBE</h4>
					<p>Don't miss any deal. Subscribe to get offers alerts.</p>
				<?php 

if($_REQUEST['submit'])
{
    $name=$_REQUEST['name'];
	 
    if(mysqli_query($con, "INSERT INTO `email` (`email`) VALUES ('$name');"))
    {
	echo "<script language='javascript'>alert('Successfully Updated !');window.location = 'index.php';</script>";
      
    }
}

?>
					<form action="" method="post">
						<div class="col-md-10 col-sm-10 col-xs-9 clear-padding">
							<input type="email" name="name" required class="form-control" placeholder="Enter Your Email">
						</div>
						<div class="col-md-2 col-sm-2 col-xs-3 clear-padding">
							<input type="submit" name="submit" style="height: 40px;background: #f2676b;color: #fff;"/>
						</div>
					</form>	
				</div>
			</div>
		</div>
		<div class="clearfix"></div>
		<div class="row sm-footer-nav text-center">
		<p class="copyright" style="float: left;margin-left: 1%;">
				&copy;	2016 All Rights Reserved Rajasthan Vacations</p>
				<p class="copyright" style="float:right;"> Design & Develop By <a href="#"> Adhunik Infosoft Technologies
			</p>
<p class="copyright">
	Visitors &nbsp;			
<img src="http://hitwebcounter.com/counter/counter.php?page=6383668&style=0006&nbdigits=5&type=ip&initCount=0" title="" Alt=""   border="0" >
 </p>
			<div class="go-up" style="margin-top: 1%;">
				<a href="#"><i class="fa fa-arrow-up"></i></a>
			</div>
		</div>
	</footer>
</section>
<!-- END: FOOTER -->

</div>
<!-- END: SITE-WRAPPER -->
<!-- Load Scripts -->
<script type="text/javascript" src="<?php echo $urlset?>js/main.js"></script>
<script src="<?php echo $urlset?>assets/js/respond.js"></script>
<script src="<?php echo $urlset?>assets/js/jquery.min.js"></script>
<script src="<?php echo $urlset?>assets/js/owl.carousel.min.js"></script>
<script src="<?php echo $urlset?>assets/js/bootstrap.min.js"></script>
<script src="<?php echo $urlset?>assets/js/jquery-ui.min.js"></script>
<script src="<?php echo $urlset?>assets/js/bootstrap-select.min.js"></script>
<script src="<?php echo $urlset?>assets/plugins/jquery.magnific-popup.min.js"></script>
<script src="<?php echo $urlset?>assets/plugins/wow.min.js"></script>
<script type="text/javascript" src="<?php echo $urlset?>assets/plugins/supersized.3.1.3.min.js"></script>
<script src="<?php echo $urlset?>assets/js/js.js"></script>
<script>
	jQuery(document).ready(function($) {
		"use strict";
		$('.image-set').magnificPopup({
			  delegate: 'a',
			  type: 'image',
			  gallery: {enabled:true}
		});
	});
</script>
<script>
		  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
		  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
		  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
		  })(window,document,'script','../../../../www.google-analytics.com/analytics.js','ga');

		  ga('create', 'UA-68058832-1', 'auto');
		  ga('send', 'pageview');

</script>
<script type="text/javascript">if(typeof wabtn4fg==="undefined"){wabtn4fg=1;h=document.head||document.getElementsByTagName("head")[0],s=document.createElement("script");s.type="text/javascript";s.src="url/to/your/button/whatsapp-button.js";h.appendChild(s);}</script>
<!-- Go to www.addthis.com/dashboard to customize your tools -->
<script type="text/javascript" src="//s7.addthis.com/js/300/addthis_widget.js#pubid=ra-575a339916c3fd7a"></script>

</body>

<script type="text/javascript" async="async" defer="defer" data-cfasync="false" src="https://mylivechat.com/chatinline.aspx?hccid=87534988"></script>

</html>
