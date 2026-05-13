<?php include'header.php'; include'slider.php';?>
<?php include'admin/config.php';?>
<section id="bt_section573c64e40a711"  class="boldSection btDarkSkin gutter inherit" style="background-color:#584528;"><div class="port"><div class="boldCell"><div class="boldCellInner"><div class="boldRow " ><div class="boldRowInner"><div class="rowItem col-md-12 col-ms-12  btTextLeft"  data-width="12"><div class="rowItemContent" ><div class="rowItemContentInner"><div class="btClear btSeparator bottomSmallSpaced noBorder" ><hr></div><div class="btText" ><div role="form" class="wpcf7" id="wpcf7-f397-p625-o1" lang="en-US" dir="ltr">

<form action="" method="post" class="wpcf7-form" novalidate="novalidate">

<div class="boldRow btBookingRow" style="z-index: 10;">
<div class="rowItem col-xs-12 col-sm-6 col-lg-2">
<span class="wpcf7-form-control-wrap ArrivalDate">
<input type="date" name="ArrivalDate" value="" class="wpcf7-form-control wpcf7-date wpcf7-validates-as-required wpcf7-validates-as-date" id="bookingArrivalDate" min="2016-05-18" max="2016-07-17" aria-required="true" aria-invalid="false" /></span>
</div>
<div class="btClear btSeparator topSmallSpaced noBorder visible-xs visible-ms">
<hr></div>
<div class="rowItem col-xs-12 col-sm-6 col-lg-2">
<span class="wpcf7-form-control-wrap DepartureDate">
<input type="date" name="DepartureDate" value="" class="wpcf7-form-control wpcf7-date wpcf7-validates-as-required wpcf7-validates-as-date" id="bookingDepartureDate" min="2016-05-19" max="2016-07-18" aria-required="true" aria-invalid="false" /></span>
</div>
<div class="btClear btSeparator topSmallSpaced noBorder visible-xs visible-ms visible-sm visible-md">
<hr></div>
<div class="rowItem col-xs-12 col-sm-6 col-lg-2">
<span class="wpcf7-form-control-wrap Room">
<select name="Room" class="wpcf7-form-control wpcf7-select wpcf7-validates-as-required" aria-required="true" aria-invalid="false"><option value="Choose a Room">Choose a Room</option><option value="Standard Double Room">Standard Double Room</option><option value="Standard Family Room">Standard Family Room</option><option value="Garden Family Room">Garden Family Room</option><option value="Deluxe Double Room">Deluxe Double Room</option><option value="Executive Junior Suite">Executive Junior Suite</option><option value="Executive Deluxe Suite">Executive Deluxe Suite</option><option value="Executive Double Suite">Executive Double Suite</option><option value="Maisonette">Maisonette</option></select></span>
</div>
<div class="btClear btSeparator topSmallSpaced noBorder visible-xs visible-ms">
<hr></div>
<div class="rowItem col-xs-12 col-sm-6 col-lg-2">
<span class="wpcf7-form-control-wrap Adults">
<select name="Adults" class="wpcf7-form-control wpcf7-select wpcf7-validates-as-required" aria-required="true" aria-invalid="false"><option value="How many Adults">How many Adults</option><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option><option value="6">6</option><option value="7">7</option><option value="8">8</option><option value="9">9</option><option value="10">10</option></select></span>
</div>
<div class="btClear btSeparator topSmallSpaced noBorder visible-xs visible-ms visible-sm visible-md">
<hr></div>
<div class="rowItem col-xs-12 col-sm-6 col-lg-2">
<span class="wpcf7-form-control-wrap Children">
<select name="Children" class="wpcf7-form-control wpcf7-select" aria-invalid="false"><option value="How many Children">How many Children</option><option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option><option value="5">5</option><option value="6">6</option><option value="7">7</option><option value="8">8</option><option value="9">9</option><option value="10">10</option></select></span>
</div>
<div class="btClear btSeparator topSmallSpaced noBorder visible-xs visible-ms">
<hr></div>
<div class="rowItem col-xs-12 col-sm-6 col-lg-2">
<div class="btBookingNext">BOOK NOW</div>
</div>
</div>
<div class="boldRow btBookingRow">
<div class="rowItem col-xs-12 col-sm-4 col-lg-5">
<span class="wpcf7-form-control-wrap Name">
<input type="text" name="Name" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false" placeholder="Your Name" /></span>
</div>
<div class="btClear btSeparator topSmallSpaced noBorder visible-xs visible-ms">
<hr></div>
<div class="rowItem col-xs-12 col-sm-4 col-lg-5">
<span class="wpcf7-form-control-wrap Email">
<input type="email" name="Email" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-required wpcf7-validates-as-email" aria-required="true" aria-invalid="false" placeholder="Your Email" /></span>
</div>
<div class="btClear btSeparator topSmallSpaced noBorder visible-xs visible-ms">
<hr></div>
<div class="rowItem col-xs-12 col-sm-4 col-lg-2">
<input type="submit" value="SEND" class="wpcf7-form-control wpcf7-submit" />
</div>
</div>
<div class="wpcf7-response-output wpcf7-display-none"></div>
</form>
</div>
</div><div class="btClear btSeparator bottomSmallSpaced noBorder" ><hr></div></div></div></div></div></div></div></div></div></section><section id="bt_section573c64e40f14b"  class="boldSection topSpaced bottomSemiSpaced gutter inherit" ><div class="port"><div class="boldCell"><div class="boldCellInner"><div class="boldRow " ><div class="boldRowInner"><div class="rowItem col-md-12 col-ms-12 btTextLeft"  data-width="8"><div class="rowItemContent" ><div class="rowItemContentInner"><header class="header btClear extralarge btDash bottomDash  btHeadlineDefaultColor btBottomDashAccentColor" ><div class="dash">
<h1><span class="headline">Hotel Welcome</span></h1></div>
		<?php 
	$sql=mysqli_query($con, "select * from text_change where topic='home'");
	$row=mysqli_fetch_array($sql);
	
	
	?>
<div class="btSubTitle" style="text-align:justify;"><?php echo $row['description'];?></div></header></div></div></div>
<div class="rowItem col-md-4 col-ms-12 btTextLeft"  data-width="4"><div class="rowItemContent" ><div class="rowItemContentInner"></div></div></div></div></div></div></div></div></section>

<section id="bt_section573c64e421941"  class="boldSection bottomSmallSpaced gutter inherit" style="background-color:#fff;"><div class="port"><div class="boldCell"><div class="boldCellInner">
<div class="boldRow " ><div class="boldRowInner"><div class="rowItem col-md-7 col-ms-12  btTextLeft"  data-width="7"><div class="rowItemContent" ><div class="rowItemContentInner"><header class="header btClear extralarge btDash bottomDash  btHeadlineDefaultColor btBottomDashAccentColor" ><div class="dash"><h1><span class="headline">Rooms</span></h1></div></header></div></div></div><div class="rowItem col-md-5 col-ms-12  btTextLeft"  data-width="5"><div class="rowItemContent" ><div class="rowItemContentInner"></div></div></div></div></div></div></div></div></section>

<section id="bt_section573c64e422df9"  class="boldSection btDarkSkin inherit" style="background-color:#e5e5e5;"><div class="port"><div class="boldCell"><div class="boldCellInner"><div class="boldRow " ><div class="boldRowInner">


	<?php
		
		$sql1=mysqli_query($con, "select * from packages limit 0,4");
		while($row1=mysqli_fetch_array($sql1))
		{
		
		?>
<div class="rowItem col-md-3 col-sm-6 col-ms-12 btTextLeft inherit btNoPadding wBackground cover" style="background-image: url(wp-content/uploads/sites/2/2016/02/summer-activity-4.jpg);" data-width="3"><div class="rowItemContent" ><div class="rowItemContentInner"><div class="bpgPhoto  btHasTitles btHasComplexContent" > 
					<a href="roomdetail.php?id=<?php echo $row1['id'];?>" target="_self"></a>
					<div class="boldPhotoBox"><div class="bpbItem"><div class = "btImage">
					<img src="admin/packagephoto/<?php echo $row1['photo'];?>" style="height:200px;">
					</div></div></div>
					<div class="captionPane btDarkSkin">
						<div class="captionTable">
							<div class="captionCell">
								<div class="captionTxt"><header class="header btClear medium btDash topDash  btHeadlineDefaultColor btBottomDashDefaultColor" ><div class="dash">
								<h3><span class="headline"><?php echo $row1['package'];?></span></h3></div>
								<div class="btSubTitle"><?php echo substr($row1['description'],0,200);?></div></header>
								<div class="btIconImageRow" ><span class="btIco btIcoDefaultType btIcoMediumSize btIcoDefaultColor"><span  data-ico-cs="&#xea2f;" class="btIcoHolder"></span></span><span class="btIco btIcoDefaultType btIcoMediumSize btIcoDefaultColor"><span  data-ico-s7="&#xe67b;" class="btIcoHolder"></span></span><span class="btIco btIcoDefaultType btIcoMediumSize btIcoDefaultColor"><span  data-ico-cs="&#xe9f3;" class="btIcoHolder"></span></span></div></div>
							</div>
						</div>
					</div>
						<div class="btShowTitle">
							<div class="btShowTitleCaptionTxt"><header class="header btClear medium btDash topDash" ><div class="dash"><h3><span class="headline"><?php echo $row1['package'];?></span></h3></div></header></div>
						</div></div></div></div></div>
						
					<?php }?>	
						
						</div></div></div></div></div></section>
						
						<section id="bt_section573c64e421941"  class="boldSection bottomSmallSpaced gutter inherit" style="background-color:#fff;"><div class="port"><div class="boldCell"><div class="boldCellInner">
<div class="boldRow " ><div class="boldRowInner"><div class="rowItem col-md-7 col-ms-12  btTextLeft"  data-width="7"><div class="rowItemContent" ><div class="rowItemContentInner"><header class="header btClear extralarge btDash bottomDash  btHeadlineDefaultColor btBottomDashAccentColor" ><div class="dash"><h1><span class="headline">Testimonials</span></h1></div></header></div></div></div><div class="rowItem col-md-5 col-ms-12  btTextLeft"  data-width="5"><div class="rowItemContent" ><div class="rowItemContentInner"></div></div></div></div></div></div></div></div></section>
						
						<section id="bt_section573c64e428322"  class="boldSection topSpaced bottomSpaced gutter inherit" ><div class="port"><div class="boldCell"><div class="boldCellInner"><div class="boldRow " ><div class="boldRowInner"><div class="rowItem col-md-12 col-ms-12  btTextLeft animate animate-fadein inherit"  data-width="12"><div class="rowItemContent" ><div class="rowItemContentInner">
						
							<?php
		
		$sql11=mysqli_query($con, "select * from feedback limit 0,1");
		$row11=mysqli_fetch_array($sql11);
		
		?>
						
						<div class="slided autoSliderHeight btSliderHidePaging btCarouselSmallNav" data-simple_arrows="yes"><div class="slidedItem firstItem"  data-thumb=""><div class="btSliderPort wBackground cover" style="background-image: url('')"><div class="btSliderCell" data-slick="yes"><div class="btSlideGutter"><div class="btSlidePane"><div class="boldRow " ><div class="boldRowInner"><div class="rowItem rowInnerItem col-ms-2  btTextCenter inherit"  ><div class="rowItemContent"><div class="rowItemContentInner"><div class="bpgPhoto  btCircleImage" ><div class = "btImage">
						<img src="admin/feedback/<?php echo $row11['photo'];?>" ></div></div>
						<header class="header btClear small" ><div class="dash">
						<div class="btSuperTitle"><span><?php echo $row11['email'];?></span></div><h4>
						<span class="headline"><?php echo $row11['name'];?></span></h4></div></header></div></div></div><div class="rowItem rowInnerItem col-ms-10  btTextLeft"  ><div class="rowItemContent"><div class="rowItemContentInner"><div class="btText" >
						<blockquote><p><?php echo $row11['comment'];?></p></blockquote>
</div><div class="btClear btSeparator bottomExtraSmallSpaced noBorder" ><hr></div></div></div></div></div></div>
<div class="btClear btSeparator bottomSpaced noBorder" ><hr></div></div></div></div></div></div>
						<?php
		
		$sql112=mysqli_query($con, "select * from feedback limit 1,10");
		while($row112=mysqli_fetch_array($sql112))
		{
		
		?>

<div class="slidedItem firstItem"  data-thumb=""><div class="btSliderPort wBackground cover" style="background-image: url('')"><div class="btSliderCell" data-slick="yes"><div class="btSlideGutter"><div class="btSlidePane"><div class="boldRow " ><div class="boldRowInner"><div class="rowItem rowInnerItem col-ms-2  btTextCenter inherit"  ><div class="rowItemContent"><div class="rowItemContentInner"><div class="bpgPhoto  btCircleImage" ><div class = "btImage">
<img src="admin/feedback/<?php echo $row112['photo'];?>" ></div></div>
<header class="header btClear small  btHeadlineDefaultColor btBottomDashDefaultColor" ><div class="dash">
<div class="btSuperTitle"><span><?php echo $row112['email'];?></span></div><h4><span class="headline"><?php echo $row112['name'];?></span></h4></div></header></div></div></div><div class="rowItem rowInnerItem col-ms-10  btTextLeft"  ><div class="rowItemContent"><div class="rowItemContentInner"><div class="btText" ><blockquote><p><?php echo $row112['comment'];?></p></blockquote>
</div><div class="btClear btSeparator bottomExtraSmallSpaced noBorder" ><hr></div></div></div></div></div></div><div class="btClear btSeparator bottomSpaced noBorder" ><hr></div></div></div></div></div></div></div></div></div></div></div></div></div></div></div></section>
<?php }?>



				<?php
		
		$amit=mysqli_query($con, "select * from special_tours");
		$bhati=mysqli_fetch_array($amit);
	
		
		?>


<section id="bt_section573c64e42cdd7"  class="boldSection gutter inherit" ><div class="port"><div class="boldCell"><div class="boldCellInner"><div class="boldRow " ><div class="boldRowInner"><div class="rowItem col-md-4 col-ms-12 btTextLeft btTextIndent btMiddleVertical btDoublePadding"  data-width="4"><div class="rowItemContent" style = "background-color:#e5e5e5;"><div class="rowItemContentInner"><div class="btClear btSeparator bottomSmallSpaced noBorder" ><hr></div>
<header class="header btClear large btDash bottomDash  btHeadlineDefaultColor btBottomDashAccentColor" >
<div class="dash"><h2><span class="headline">Hotel Welcome</span></h2></div>
<div class="btSubTitle"><?php echo substr($bhati['description'],0,400)?></div></header>
<div class="btClear btSeparator bottomSmallSpaced noBorder" ><hr></div></div></div></div>
<div class="rowItem col-md-8 col-ms-12 btTextLeft"  data-width="8">
<div class="rowItemContent" ><div class="rowItemContentInner">
<div class="slided autoSliderHeight btSliderHidePaging btCarouselSmallNav" data-simple_arrows="yes">


<div class="slidedItem firstItem"  data-thumb=""><div class="btSliderPort wBackground cover" style="background-image: url('')"><div class="btSliderCell" data-slick="yes"><div class="btSlideGutter"><div class="btSlidePane"><div class="bpgPhoto " >
<div class = "btImage">
<img src="admin/specialtoursphoto/<?php echo $bhati['photo']?>" style="height: 420px;"></div></div></div></div></div></div></div>

<div class="slidedItem firstItem"  data-thumb=""><div class="btSliderPort wBackground cover" style="background-image: url('')"><div class="btSliderCell" data-slick="yes"><div class="btSlideGutter"><div class="btSlidePane"><div class="bpgPhoto " ><div class = "btImage"><img src="admin/specialtoursphoto/<?php echo $bhati['photo2']?>" style="height: 420px;" ></div></div></div></div></div></div></div>

<div class="slidedItem firstItem"  data-thumb=""><div class="btSliderPort wBackground cover" style="background-image: url('')"><div class="btSliderCell" data-slick="yes"><div class="btSlideGutter"><div class="btSlidePane"><div class="bpgPhoto " ><div class = "btImage"><img src="admin/specialtoursphoto/<?php echo $bhati['photo3']?>" style="height: 420px;"></div></div></div></div></div></div></div>

</div></div></div></div></div></div>

<div class="boldRow " ><div class="boldRowInner"><div class="rowItem col-md-12 col-ms-12  btTextLeft"  data-width="12"><div class="rowItemContent" ><div class="rowItemContentInner"><div class="btClear btSeparator topSmallSpaced noBorder" ><hr></div></div></div></div></div></div></div></div></div></section>

		</div><!-- /boldthemes_content -->
 
	</div><!-- /contentHolder -->
</div><!-- /contentWrap -->


<?php include'footer.php';?>