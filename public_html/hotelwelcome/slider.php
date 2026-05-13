<!DOCTYPE html>
<html lang="en">
  <head>
    
    <!-- Respomsive slider -->
    <link href="css/responsive-slider.css" rel="stylesheet">
  </head>
  <body>
    <?php include'admin/config.php'?>
      <!-- Responsive slider - START -->
    	<div class="responsive-slider" data-spy="responsive-slider" data-autoplay="true">
        <div class="slides" data-group="slides">
      		<ul>
			<?php
                                            $sql35=mysqli_query($con, "select * from banner");
                                           while($data35=mysqli_fetch_array($sql35)){
                                            ?>
  	    		<li>
              <div class="slide-body" data-group="slide">
                <img src="admin/banner/<?php echo $data35['photo'];?>">              </div>
  	    		</li>
  	    <?php }?>
  	    	</ul>
        </div>
		<a class="slider-control left" href="#" data-jump="prev">Prev</a>
      <a class="slider-control right" href="#" data-jump="next">Next</a>
    	</div>
      <!-- Responsive slider - END -->
 
  <!--  <script src="js/jquery.js"></script>-->
    <!--<script src="js/jquery.event.move.js"></script>-->
    <script src="js/responsive-slider.js"></script>
  </body>
</html>