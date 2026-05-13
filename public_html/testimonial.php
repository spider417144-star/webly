<?php include'header.php';?>

<div class="row modify-search modify-car">
		<div class="container clear-padding">
			<h2 style="color:#fff;text-align:center;">Testimonials</h2>
		</div>
	</div>

<div class="row" style="background:#fff;">
	<div class="container">

		<div class="col-md-23 hotel-listing">
			
			<!-- START: SORT AREA -->
			<div class="sort-area col-sm-10">
				<div class="col-md-9 col-sm-9">
			<h3>Testimonials</h3>
				</div>
			</div>
			<!-- END: SORT AREA -->
			
			<!-- START: HOTEL LIST VIEW -->
			<div class="switchable col-md-12 clear-padding">
				
			
				
				<div class="clearfix visible-sm-block"></div>
				<?php
									$sql11=mysqli_query($con, "select * from feedback where ap='1'");
									while($row11=mysqli_fetch_array($sql11)){
									
									 ?>
				<div  class="hotel-list-view">
					<div class="wrapper">
						<div class="col-md-4 col-sm-6 switch-img clear-padding">
							<img src="<?php echo $urlset?>admin/galleryphoto/<?php echo $row11['photo'];?>" style="width: 80%;height: 130px;">
						</div>
						<div class="col-md-6 col-sm-6 hotel-info">
							<div>
								<div class="hotel-header">
									<h5><?php echo $row11['name'];?></h5>
								<p><?php echo $row11['email'];?></p>
								</div>
								
								<div class="car-detail">
								
									<div class="col-md-12 col-sm-12 col-xs-12 clear-padding">
										<p><?php echo $row11['comment'];?></p>
									</div>
									<div class="clearfix"></div>
									
								</div>
							</div>
						</div>
					
						
					</div>
				</div>
				<?php }?>
				<!-- END: HOTEL LIST VIEW -->
				<div class="clearfix"></div>
			</div>
			<div class="clearfix"></div>
			<!-- START: PAGINATION -->
			<div class="bottom-pagination">
				<nav class="pull-right">
					
				</nav>
			</div>
			<!-- END: PAGINATION -->
		</div>
		<!-- END: INDIVIDUAL LISTING AREA -->
	</div>
</div>
<?php include'footer.php';?>