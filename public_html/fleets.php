<?php include'header.php';?>
<?php
$title=$_REQUEST['title'];
$row=mysqli_query($con, "select * from fleetlist where title='$title'");
$sql=mysqli_fetch_array($row);
?>
<div class="row modify-search modify-car">
		<div class="container clear-padding">
			<h2 style="color:#fff;text-align:center;"><?php echo $sql['name'];?></h2>
		</div>
	</div>

<div class="row" style="background:#fff;">
	<div class="container">
		<!-- START: FILTER AREA -->
		<div class="col-md-3 clear-padding">
			<div class="filter-head text-center">
				<h2>Fleets</h2>
			</div>
			<div class="filter-area">
				
				<div class="facilities-filter filter">
					<ul>
					<?php
									$sql1=mysqli_query($con, "select * from fleets where title='$title'");
									while($row1=mysqli_fetch_array($sql1)){
									
									 ?>
						<li><a href="#"><?php echo $row1['metatitle']?></a></li>
						<?php }?>
					</ul>
				</div>
			</div>
		</div>
		<!-- END: FILTER AREA -->
		
		<!-- START: INDIVIDUAL LISTING AREA -->
		<!-- START: INDIVIDUAL LISTING AREA -->
		<div class="col-md-9 hotel-listing">
			
			<!-- START: SORT AREA -->
			<div class="sort-area col-sm-10">
				<div class="col-md-9 col-sm-9">
			<h3><?php echo $sql['name'];?></h3>
				</div>
			</div>
			<!-- END: SORT AREA -->
			
			<!-- START: HOTEL LIST VIEW -->
			<div class="switchable col-md-12 clear-padding">
				
			
				
				<div class="clearfix visible-sm-block"></div>
				<?php
									$sql11=mysqli_query($con, "select * from fleets where title='$title'");
									while($row11=mysqli_fetch_array($sql11)){
									
									 ?>
				<div  class="hotel-list-view">
					<div class="wrapper">
						<div class="col-md-4 col-sm-6 switch-img clear-padding">
							<img src="<?php echo $urlset?>admin/galleryphoto/<?php echo $row11['photo'];?>" alt="cruise">
						</div>
						<div class="col-md-6 col-sm-6 hotel-info">
							<div>
								<div class="hotel-header">
									<h5><?php echo $row11['name'];?></h5>
									<!--<p><?php echo $row11['title'];?></p>-->
								</div>
								
								<div class="car-detail">
									<div class="col-md-12 col-sm-12 col-xs-12 clear-padding">
										<p>Air Conditioned : &nbsp;&nbsp;<?php echo $row11['air'];?></p>
									</div>
									
									<div class="clearfix"></div>
									<div class="col-md-12 col-sm-12 col-xs-12 clear-padding">
										<p>Seating Capacity : &nbsp;&nbsp;<?php echo $row11['seat'];?></p>
									</div>
									<div class="col-md-12 col-sm-12 col-xs-12 clear-padding">
										<p><?php echo $row11['km'];?></p>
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