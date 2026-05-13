<!DOCTYPE html>
<html lang="en">
  <head>
    
    <!-- Respomsive slider -->
    <link href="css/responsive-slider.css" rel="stylesheet">
  </head>
  <body>
    
      <!-- Responsive slider - START -->
    	<div class="responsive-slider" data-spy="responsive-slider" data-autoplay="true">
        <div class="slides" data-group="slides">
      		<ul style="margin:0px;">
<?php
$row=mysqli_query($con, "select * from banner");
while($sql=mysqli_fetch_array($row)){


?>
  	    		<li>
              <div class="slide-body" data-group="slide">
			  <div class="caption header" data-animate="slideAppearRightToLeft" data-delay="500" data-length="300">
                    <h2 style="background: rgba(0, 0, 0, 0.4);padding: 10px;"><?php echo $sql['name'];?></h2>
                   
                  </div>
                <img src="admin/galleryphoto/<?php echo $sql['photo'];?>">              </div>
  	    		</li>
  	    	
		<?php }?>		
  	    	</ul>
			    <a class="slider-control left" href="#" data-jump="prev">Prev</a>
      <a class="slider-control right" href="#" data-jump="next">Next</a>
        </div>
    	</div>
      <!-- Responsive slider - END -->
 
    <script src="js/jquery.js"></script>
    <script src="js/jquery.event.move.js"></script>
    <script src="js/responsive-slider.js"></script>
  </body>
</html>