<?php include'header.php';?>
<?php
$title=$_REQUEST['metatitle'];
$row=mysqli_query($con, "select * from heritage where metatitle='$title'");
$sql=mysqli_fetch_array($row);
?>
<div class="row page">
		<img src="<?php echo $urlset;?>admin/galleryphoto/<?php echo $sql['image'];?>" style="height: 200px;width: 100%;">
		<div class="container clear-padding text-center flight-title">
			<h3 style="margin-top: -10%;font-weight: bold;"><?php echo $sql['naam'];?></h3>
		</div>
	</div>
	
	<div class="row gallery-row">
		<div class="container clear-padding">
			<div class="image-set">
			<?php
			$row1=mysqli_query($con, "select * from heritage where metatitle='$title'");
            while($sql1=mysqli_fetch_array($row1))
			{
?>
				<div class="col-md-3 col-sm-4">
					<div class="image-wrapper">
						<img src="<?php echo $urlset?>admin/galleryphoto/<?php echo $sql1['image'];?>" alt="<?php echo $sql1['title'];?>" style="height: 200px;">
						<div class="img-caption">
							<div class="link">
								<a title="<?php echo $sql1['title'];?>" href="<?php echo $urlset?>admin/galleryphoto/<?php echo $sql1['image'];?>">
									<i class="fa fa-plus"></i>
								</a>
							</div>
						</div>
					</div>
				</div>
				<?php }?>
				<div class="col-md-12 col-sm-12">
				<div class="image-wrapper" style="margin-top: 5px;">
					<?php echo $sql['title'];?>
						
					</div>
					<div class="image-wrapper" style="margin-top: 5px;">
					<?php echo $sql['duration'];?>
						
					</div>
					<div class="image-wrapper" style="margin-top: 0px;">
					<?php echo $sql['description'];?>
						
					</div>
				
				</div>
			</div>
		</div>
	</div>

<?php include'footer.php';?>