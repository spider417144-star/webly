<?php include'header.php'; include'slider.php';?>
<?php include'admin/config.php';?>

<section class="hotel-product home-product">
	<!-- START: PRODUCT ROW 1 -->
	<div class="row light-row">
			<div class="col-md-6 clear-padding wow slideInLeft">
				<div class="product-wrapper">
					<?php 
			$row2=mysqli_query($con, "select * from romantic group by type ASC limit 0,1");
			$sql2=mysqli_fetch_array($row2);
		?>
					<div class="col-md-6 col-sm-6 home-product-padding tooltip-right">
						<h4>Rajasthan Forts</h4>
						<h5><i class="fa fa-map-marker"></i> Jaipur, Udaipur, Alwar, Bundi, Bikaner, Jaisalmer, Kota, Sawai Madhopur, Jodhpur</h5>
						<p>Forts in Rajasthan, Rajasthan Forts, Rajasthan Forts Tour, Forts Tour Rajasthan, Historical Fort Rajasthan, Rajasthan Tourism Forts, Forts Of Rajasthan, Heritage Forts Rajasthan</p>
						
						
						<div class="pricing-info">
							
							<div class="pull-right">
								<a href="<?php echo $urlset;?>tours.php?type=<?php echo $sql2['type'];?>" class="wow fadeIn">Read More</a>
							</div>
						</div>
						<div class="clearfix"></div>
					</div>
					<div class="col-md-6 col-sm-6 clear-padding image-sm text-center">
						<img src="img/rajasthanfort.jpg" alt="cruise">
						<div class="detail-link-wrapper">
							<div class="detail-link">
								<a href="#"><i class="fa fa-search"></i></a>
							</div>
						</div>
					</div>
				</div>
				<div class="clearfix"></div>
				<div class="product-wrapper">
						<?php 
			$row22=mysqli_query($con, "select * from romantic group by type ASC limit 1,1");
			$sql22=mysqli_fetch_array($row22);
		?>
					<div class="col-md-6 col-sm-6 clear-padding image-sm text-center">
						<img src="img/wildlife.jpg" alt="cruise">
						<div class="detail-link-wrapper">
							<div class="detail-link">
								<a href="#"><i class="fa fa-search"></i></a>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-sm-6 home-product-padding tooltip-left">
						<h4>Rajasthan Wildlife Sancturies</h4>
						<h5><i class="fa fa-map-marker"></i> <?php echo $sql22['title'];?></h5>
						<p><?php echo $sql22['description'];?></p>
					
						<div class="pricing-info">
							
							<div class="pull-right">
								<a href="<?php echo $urlset;?>tours.php?type=<?php echo $sql22['type'];?>" class="wow fadeIn">Read More</a>
							</div>
						</div>
						<div class="clearfix"></div>
					</div>
				</div>
			</div>
			<div class="clearfix visible-sm-block"></div>
			<div class="col-md-6 clear-padding image-lg wow slideInRight">
						<?php 
			$amit=mysqli_query($con, "select * from golden group by naam");
			$chintu=mysqli_fetch_array($amit);
		?>
				<img src="<?php echo $urlset;?>img/goldentour.png" alt="cruise">
				<div class="overlay">
					<div class="product-detail text-center">
						<h3>Golden Triangle Tour</h3>
						<h5><i class="fa fa-map-marker"></i> <?php echo $chintu['title'];?></h5>
						<p><?php echo $chintu['description'];?></p>
						
						<div class="clearfix"></div>
						<div class="pricing-info">
							<div class="pull-right">
								<a href="#" class="wow fadeIn">BOOK NOW</a>
							</div>
							<div class="pull-right" style="float: left!important;">
								<a href="#" class="wow fadeIn">READ MORE</a>
							</div>
						</div>
						<div class="clearfix"></div>
					</div>
				</div>
			</div>
	</div>
	<!-- END: PRODUCT ROW 1 -->
</section>

<!-- END: PRODUCT SECTION -->

<!-- BEGIN: TOP DESTINATION -->

<section id="top-tour-row">

	<div class="row top-tour" style="background: #fff;">
	
		<div class="container">
			<div class="section-title text-center">
				<h2 style="color:black;">EXCLUSIVE TOURS OF RAJASTHAN</h2>
				<h4 style="color:black;">BOOK NOW YOUR HOT TOURS</h4>
			</div>
			<?php 
			$row=mysqli_query($con, "select * from exclusive group by naam ASC");
			while($sql=mysqli_fetch_array($row))
			{
			
			?>
			
			
			
			
			<div class="col-md-4 col-sm-6 tour-grid clear-padding wow slideInUp" data-wow-delay="0.6s">
				<img src="admin/galleryphoto/<?php echo $sql['image'];?>" style="height:260px;width: 100%;" alt="<?php echo $sql['naam'];?>">
				<div class="tour-brief">
					<div class="pull-left">
						<h4><i class="fa fa-map-marker"></i><a href="exclusive-tours.php?metatitle=<?php echo $sql['metatitle'];?>" style="color:#fff;"><?php echo $sql['naam'];?></a></h4>
					</div>
					<!--<div class="pull-right">
						<h4>$499</h4>
					</div>-->
				</div>
				<div class="tour-detail text-center">
					<p><strong><i class="fa fa-map-marker"></i>Itinerary: </strong><?php echo $sql['title'];?></p>
					<p><strong><i class="fa fa-clock-o"></i>Duration: </strong><?php echo $sql['duration'];?></p>
					<p><a href="exclusive-tours.php?metatitle=<?php echo $sql['metatitle'];?>">DETAIL</a></p>
				</div>
			</div>
			
			<?php }?>
			
		</div>
	</div>
</section>

<!-- END: TOP DESTINATION -->
<!-- BEGIN: RECENT BLOG POST -->
<section id="recent-blog">
	<div class="row top-offer">
		<div class="container">
			<div class="section-title text-center">
				<h2>ABOUT RAJASTHAN</h2>
				
			</div>
			<div class="owl-carousel" id="post-list">
				
					<?php 
			$row1=mysqli_query($con, "select * from aboutrajasthan group by naam ASC");
			while($sql1=mysqli_fetch_array($row1))
			{
			
			?>
				
			<div class="room-grid-view wow slideInUp" data-wow-delay="0.6s">
					<img src="admin/galleryphoto/<?php echo $sql1['image'];?>" style="height: 160px;" alt="<?php echo $sql1['naam'];?>">
					<div class="room-info">
						<div class="post-title">
							<h5><?php echo $sql1['naam'];?></h5>
							<p><?php echo $sql1['title'];?></p>
						</div>
						<div class="post-desc">
							<p><?php echo $sql1['description'];?></p>
						</div>
						<div class="room-book">
							<!--<div class="col-md-8 col-sm-6 col-xs-6 clear-padding post-alt">
								<h5><i class="fa fa-comments"></i> 2 <i class="fa fa-share-alt"></i> 20 </h5>
							</div>-->
							<div class="col-md-4 col-sm-6 col-xs-6 clear-padding">
								<a href="<?php echo $urlset;?>about-rajasthan.php?metatitle=<?php echo $sql1['metatitle'];?>" class="text-center">MORE</a> 
							</div>
						</div>
						<div class="clearfix"></div>
					</div>
				</div>
				<?php }?>
				
				
			</div>
		</div>
	</div>
</section>
<!-- END: RECENT BLOG POST -->

<!-- START: HOTEL GALLERY -->
<section id="hotel-gallery">
		<?php 
			$row17=mysqli_query($con, "select * from wonder");
			$sql17=mysqli_fetch_array($row17);
			$title=$sql17['naam'];
			?>
	<div class="row flex-row">
		<div class="col-lg-5 col-md-5 col-sm-5 hotel-gallery-desc flex-item">
			<div class="section-title">
				<h2 style="font-size:24px">WONDERFUL RAJASTHAN</h2>
				
			</div>
			<div class="tour-gallery">
				<p><?php echo $sql17['title']?></p>
                                <p><?php echo substr($sql17['description'],0,150)?></p>
				<!--<p><i class="fa fa-clock-o"></i><strong>Duration: </strong><?php echo $sql17['title']?></p>-->
				<!--<p><i class="fa fa-eye"></i><strong>Main Attraction: </strong>Eiffel Tower, Rijksmuseum, Van Gogh Museum, London Eye, Tower Of London</p>-->
				
				<div class="col-md-6 col-sm-12 col-xs-6 detail-link text-center">
					<a href="<?php echo $urlset;?>wonderful-rajasthan">READ MORE</a>
				</div>
			</div>
			<div class="clearfix"></div>
		</div>
		<div class="col-lg-7 col-md-7 col-sm-7 clear-padding flex-item hotel-gallery-img">
			<div id="hotel-images" class="carousel slide" data-ride="carousel">
					<!--<ol class="carousel-indicators">
						<li data-target="#hotel-images" data-slide-to="0" class="active"></li>
						<li data-target="#hotel-images" data-slide-to="1"></li>
						<li data-target="#hotel-images" data-slide-to="2"></li>
					</ol>-->
					<div class="carousel-inner" role="listbox">
							<?php 
			$row1777=mysqli_query($con, "select * from wonder where naam='$title'");
			$sql1777=mysqli_fetch_array($row1777);
			
			
			?>
						<div class="item active">
							<img src="admin/galleryphoto/<?php echo $sql1777['image']?>" style="height:500px;" alt="Cruise">
								<h2 style="right: 20px;display: block;position: absolute;bottom: 0px;background: rgba(0, 0, 0, 0.4) none repeat scroll 0% 0%;color: rgb(255, 255, 255);padding: 5px;"><?php echo $sql1777['name']?></h2>
						</div>
						
								<?php 
			$row177=mysqli_query($con, "select * from wonder where naam='$title' limit 1,150");
			while($sql177=mysqli_fetch_array($row177)){
			
			?>
						<div class="item">
							<img src="admin/galleryphoto/<?php echo $sql177['image']?>" style="height:500px;" alt="Cruise">
								<h2 style="right: 20px;display: block;position: absolute;bottom: 0px;background: rgba(0, 0, 0, 0.4) none repeat scroll 0% 0%;color: rgb(255, 255, 255);padding: 5px;"><?php echo $sql177['name']?></h2>
						</div>
						<?php }?>
					</div>
					<a class="left carousel-control" href="#hotel-images" role="button" data-slide="prev">
						<span class="fa fa-chevron-left" aria-hidden="true"></span>
						<span class="sr-only">Previous</span>
					</a>
					<a class="right carousel-control" href="#hotel-images" role="button" data-slide="next">
						<span class="fa fa-chevron-right" aria-hidden="true"></span>
						<span class="sr-only">Next</span>
					</a>
			</div>
		</div>
	</div>
</section>

<section id="recent-blog" style="background: #fff;">

<div class="space" style="border:.5px solid black; display:flex; margin:0px;"></div>
<h2 style="font-size:24px;margin-left: 4%;">ABOUT RAJASTHAN VACATIONS</h2>
	<div class="row flex-row">
													<?php
$row12=mysqli_query($con, "select * from text_change where topic='aboutus'");
$sql12=mysqli_fetch_array($row12);
?>
		<div class="col-lg-8 col-md-8 col-sm-8  hotel-gallery-desc flex-item" style="background: #fff;padding-top: 0px!important;">
			
			<div class="tour-gallery">
				<h6 style="font-size: 14px;"><?php echo substr($sql12['description'],0,2100);?>
				<a href="<?php $urlset;?>aboutus">read more....</a>
				</h6>
			
			
			</div>
			<div class="clearfix"></div>
		</div>
		<div class="col-md-4 col-sm-4 booking-sidebar">
					
					<div class="sidebar-item recent-post" style="margin-top:0px;">
						<h4 style="background: #f2676b none repeat scroll 0 0;color:#fff;text-align:center;">Testimonials</h4>
						<div class="sidebar-body">
							
								<?php
			$row1=mysqli_query($con, "select * from  feedback where ap='1'");
            while($sql1=mysqli_fetch_array($row1))
			{
?>
							<div class="clearfix"></div>
							<div class="wrapper">
								<div class="col-md-3 col-sm-3 col-xs-3 clear-padding">
									<img src="<?php echo $urlset;?>admin/galleryphoto/<?php echo $sql1['photo'];?>"  style="border-radius: 50%;height: 60px;width: 60px;">
								</div>
								<div class="col-md-9 col-sm-9 col-xs-9">
<h5><?php echo $sql1['name'];?></h5>
									<a href="<?php echo $urlset;?>testimonial"><p><?php echo substr($sql1['comment'],0,150);?></p>
									</a>
								</div>
							</div>
							<?php }?>
							<a href="<?php echo $urlset;?>testimonial" style="text-align: right;color: #000; font-size: 20px;"><p style="color: #f2676b;">View all</p>
									</a>
							
						</div>
	
					</div>
					
				</div>
	</div>
</section>



<?php include'footer.php';?>