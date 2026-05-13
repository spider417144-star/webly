<?php include'header.php';?>

<div class="row page-title">
		<div class="container clear-padding text-center flight-title">
			<h3>Event & Conferance</h3>
			
		</div>
	</div>
	
	<div class="row gallery-row">
	<h1 style="text-align: center;">Event & Conferance</h1>
		<div class="container clear-padding">
			<div class="image-set">
			<?php
			$row1=mysqli_query($con, "select * from event");
            while($sql1=mysqli_fetch_array($row1))
			{
?>
				<div class="col-md-3 col-sm-4">
					<div class="image-wrapper">
						<img src="<?php echo $urlset?>admin/galleryphoto/<?php echo $sql1['photo'];?>" alt="<?php echo $sql1['title'];?>">
						<div class="img-caption">
							<div class="link">
								<a title="<?php echo $sql['title'];?>" href="<?php echo $urlset?>admin/galleryphoto/<?php echo $sql1['photo'];?>">
									<i class="fa fa-plus"></i>
								</a>
							</div>
						</div>
					</div>
					<h3 style="text-align: center;"><?php echo $sql1['name'];?></h3>
				</div>
				<?php }?>
				
			</div>
		</div>
	</div>

<?php include'footer.php';?>