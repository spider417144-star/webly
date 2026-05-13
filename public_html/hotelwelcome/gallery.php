<?php include'header.php';?>
<?php include'admin/config.php'?>
<div class="btContentWrap btClear" style="padding-top: 195px;">
				<div class="btContentHolder">
						<div class="btContent">
			<section id="bt_section574421e93c9c7" class="boldSection topSpaced bottomSemiSpaced gutter inherit"><div class="port"><div class="boldCell"><div class="boldCellInner"><div class="boldRow "><div class="boldRowInner btTableRow"><div class="rowItem col-md-8 col-ms-12 btTextLeft btMiddleVertical" data-width="8"><div class="rowItemContent"><div class="rowItemContentInner"><header class="header btClear extralarge btDash bottomDash  btHeadlineDefaultColor btBottomDashAccentColor"><div class="dash"><h1><span class="headline">Gallery</span></h1></div></header></div></div></div>
			<div class="rowItem col-md-4 col-ms-12 btTextLeft btMiddleVertical" data-width="4"><div class="rowItemContent"><div class="rowItemContentInner"></div></div></div></div></div>
			<div class="boldRow "><div class="boldRowInner">
			
			
				<?php
                                            $sql35=mysqli_query($con, "select * from city_tour");
                                           while($data35=mysqli_fetch_array($sql35)){
                                            ?>
					<div class="rowItem col-md-3 col-sm-6 col-ms-12 btTextLeft" data-width="3">
			<div class="rowItemContent"><div class="rowItemContentInner"><div class="bpgPhoto  btHasComplexContent"> 
					<a href="#" target="_self"></a>
					<div class="boldPhotoBox"><div class="bpbItem"><div class="btImage">
					<img src="admin/citytoursphoto/<?php echo $data35['photo']?>" style="height: 150px;
">
					</div></div></div>
					</div>
					<div class="btClear btSeparator topSmallSpaced noBorder"><hr></div>
					<header class="header btClear medium btDash topDash"><div class="dash">
					<h3><span class="headline"><?php //echo $data35['name'];?></span></h3></div></header></div></div></div>
					
					<?php }?>
					
					
					</div></div>
					
					</div></div></div></section>
					
							</div><!-- /boldthemes_content -->
 
	</div><!-- /contentHolder -->
</div>



<?php include'footer.php';?>