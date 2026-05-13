<?php include'header.php';?>
<?php include'admin/config.php';?>
<?php 
$type=$_REQUEST['type'];
$row9=mysqli_query($con, "select * from romantic where type='$type'");
$sql9=mysqli_fetch_array($row9);
?>
<div class="row page-title modify-holiday">
		<div class="container clear-padding text-center flight-title">
			<h3><?php echo $sql9['type']?></h3>
			
		</div>
	</div>
	
	<div class="row" style="background:#fff">
	<div class="container clear-padding">
		
		<!-- START: INDIVIDUAL LISTING AREA -->
		<div class="col-md-12 clear-padding holidays-listing">
			<!-- START: HOLIDAYS GRID VIEW -->
			
			
			<?php 
			$row=mysqli_query($con, "select * from romantic where type='$type' group by naam");
			while($sql=mysqli_fetch_array($row))
			{
			
			?>
			
			
			
			
			<div class="col-md-3 col-sm-6" style="height:400px;">
				<div class="holiday-grid-view">
					<div class="holiday-header-wrapper">
						<div class="holiday-header">
							<div class="holiday-img">
								<img src="admin/galleryphoto/<?php echo $sql['image'];?>" style="height:150px;width:100%" alt="<?php echo $sql['naam'];?>">
							</div>
							<!--<div class="holiday-price">
								<h5><?php echo $sql['duration'];?></h5>
							</div>-->
							<div class="holiday-title">
								<h3><?php echo $sql['naam'];?></h3>
								<!--<h5><?php echo $sql['title'];?></h5>-->
							</div>
						</div>
					</div>
					<div class="holiday-details">
					
						<div class="col-md-12 col-sm-12 col-xs-12">
							<p class="sm-text"><?php echo $sql['title'];?></p>
						</div>
					</div>
					<div class="holiday-footer text-center">
						<div class="col-md-8 col-sm-8 col-xs-8 view-detail">
							<a href="<?php echo $urlset;?>tour-detail.php?metatitle=<?php echo $sql['metatitle'];?>">VIEW DETAILS</a>
						</div>
						
					</div>

<div class="holiday-footer text-center">
						<div class="col-md-12 col-sm-12 col-xs-12 view-detail">
					<span class='st_facebook_large' displayText='Facebook'></span>
<span class='st_twitter_large' displayText='Tweet'></span>
<span class='st_linkedin_large' displayText='LinkedIn'></span>
<span class='st_pinterest_large' displayText='Pinterest'></span>
<span class='st_instagram_large' displayText='Instagram'></span>
<span class='st_googleplus_large' displayText='GooglePlus'></span>
						</div>
						
					</div>
				</div>
			</div>
			
			<?php }?>
		
			<div class="clearfix"></div>
			<div class="bottom-pagination">
				
			</div>
			<!-- END: HOTEL GRID VIEW -->
			
			<!-- START: PAGINATION -->
			
			<!-- END: PAGINATION -->
		</div>
		<!-- END: INDIVIDUAL LISTING AREA -->
	</div>
</div>

<?php include'footer.php';?>