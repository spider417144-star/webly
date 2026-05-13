<?php include'header.php';?>
<?php include'admin/config.php'?>
<div class="btContentWrap btClear">
				<div class="btContentHolder">
						<div class="btContent">
			<section id="bt_section573c653d69d07"  class="boldSection topSpaced bottomSpaced gutter inherit" >
			<div class="port"><div class="boldCell"><div class="boldCellInner"><div class="boldRow " >
			<div class="boldRowInner"><div class="rowItem col-md-8 col-ms-12 btTextLeft"  data-width="8"><div class="rowItemContent" ><div class="rowItemContentInner"><header class="header btClear extralarge btDash bottomDash  btHeadlineDefaultColor btBottomDashAccentColor" ><div class="dash"><h1><span class="headline">Facilities</span></h1></div>
					<?php 
	$sql1=mysqli_query($con, "select * from text_change where topic='facilities'");
	$row1=mysqli_fetch_array($sql1);
	
	
	?>
			<div class="btSubTitle"><?php echo $row1['description'];?></div></header>
			</div></div></div>
			<div class="rowItem col-md-4 col-ms-12 btTextLeft"  data-width="4"><div class="rowItemContent" ><div class="rowItemContentInner"></div></div></div></div></div></div></div></div></section>
			
					</div><!-- /boldthemes_content -->
 
	</div><!-- /contentHolder -->
</div>



<?php include'footer.php';?>