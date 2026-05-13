<?php include'header.php';?>
<div class="row page-title">
		<div class="container clear-padding text-center flight-title">
			<h3>CONTACT US</h3>
			<h4 class="thank">Let's Get Connected</h4>
		</div>
	</div>
	<div class="row contact-address">
		<div class="container clear-padding">
			<div class="text-center">
				<h2>GET IN TOUCH</h2>
				<div class="space"></div>
				<div class="col-md-4 col-sm-4">
				<?php
$row=mysqli_query($con, "select * from text_change where topic='address'");
$sql=mysqli_fetch_array($row);
?>
					<i class="fa fa-map-marker"></i>
					<p><?php echo $sql['description']?></p>
				</div>
				<div class="col-md-4 col-sm-4">
								<?php
$row1=mysqli_query($con, "select * from text_change where topic='emailid'");
$sql1=mysqli_fetch_array($row1);
?>
					<i class="fa fa-envelope-o"></i>
					<p><?php echo $sql1['description']?></p>
				</div>
				<div class="col-md-4 col-sm-4">
												<?php
$row12=mysqli_query($con, "select * from text_change where topic='phone'");
$sql12=mysqli_fetch_array($row12);
?>
					<i class="fa fa-phone"></i>
					<p><?php echo $sql12['description']?></p>
				</div>
			</div>
		</div>
	</div>
	<div class="row" style="background:#fff;">
		<div class="container clear-padding">
			<div class="col-md-6 col-sm-6">
				<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3557.647448422808!2d75.73923431470106!3d26.91468176648536!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396db361bff54699%3A0x34534f3f8d3c6e9c!2sC-13%2C+Vaishali+Marg%2C+Block+C%2C+Vaishali+Nagar%2C+Jaipur%2C+Rajasthan+302032!5e0!3m2!1sen!2sin!4v1462198537243" width=500" height="450" frameborder="0" style="border:0" allowfullscreen></iframe>
			</div>
			<div class="col-md-6 col-sm-6 contact-form">
				<div class="col-md-12">
					<h2>DROP A MESSAGE</h2>
					<h5>Drop Us a Message</h5>
				</div>
				<form >
					<div class="col-md-6 col-sm-6">
						<input type="text" name="name" required class="form-control" placeholder="Your Name">
					</div>
					<div class="col-md-6 col-sm-6">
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
						<button type="submit" class="btn btn-default submit-review">SEND YOUR MESSAGE</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<?php include'footer.php';?>