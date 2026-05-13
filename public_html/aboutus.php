<?php include'header.php';?>
	<?php
	
									$sqla=mysqli_query($con, "select * from text_change where topic='aboutus'");
									$rowa=mysqli_fetch_array($sqla);
									
									 ?>
<div class="row page">
		<img src="<?php echo $urlset;?>admin/galleryphoto/<?php echo $rowa['photo'];?>" style="height: 200px;width: 100%;">
		<div class="container clear-padding text-center flight-title">
			<h3 style="margin-top: -10%;font-weight: bold;">About Us</h3>
		</div>
	</div>
	<div class="row" style="background:#fff;">
		<div class="container clear-padding">
			<div>
				<div class="col-md-12 col-sm-12">
					<div class="single-post-wrapper">
						<div class="blog-title">
							<h3>About Us</h3>
							
						</div>
						<div class="main-content">
						
							<p><?php echo $rowa['description'];?></p>
						
						</div>
					</div>
				</div>
				
			</div>
		</div>
	</div>

<?php include'footer.php';?>