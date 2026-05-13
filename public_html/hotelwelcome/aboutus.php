<?php include'header.php';?>
<?php include'admin/config.php'?>
<div class="btContentWrap btClear">
				<div class="btContentHolder">
						<div class="btContent">
						<section id="bt_section5744293bdb197" class="boldSection btDivider topSpaced bottomSemiSpaced gutter inherit" style="padding-bottom:0px;">
						<div class="port"><div class="boldCell"><div class="boldCellInner"><div class="boldRow "><div class="boldRowInner btTableRow"><div class="rowItem col-md-8 col-ms-12 btTextLeft btMiddleVertical" data-width="8"><div class="rowItemContent"><div class="rowItemContentInner"><header class="header btClear extralarge btDash bottomDash  btHeadlineDefaultColor btBottomDashAccentColor"><div class="dash"><h1><span class="headline">About us </span></h1></div></header></div></div></div><div class="rowItem col-md-4 col-ms-12 btTextLeft btMiddleVertical" data-width="4"><div class="rowItemContent"><div class="rowItemContentInner"></div></div></div></div></div></div></div></div></section>
						<?php 
	$sql=mysqli_query($con, "select * from photo_change where topic='aboutus'");
	$row=mysqli_fetch_array($sql);
	
	
	?>
			<section id="bt_section573c64ff78fe7"  class="boldSection topSpaced bottomSpaced gutter inherit wBackground cover">
			<div class="port"><div class="boldCell"><div class="boldCellInner"><div class="boldRow " ><div class="boldRowInner">
			<img src="admin/photochange/<?php echo $row['photo'];?>" style="width:100%;height:350px;">
			
			</div></div></div></div></div></section>
			
			<section id="bt_section573c64ff7ab52"  class="boldSection topSpaced bottomSpaced gutter inherit" ><div class="port">
			<div class="boldRow " ><div class="boldRowInner"><div class="rowItem col-md-12 col-ms-12  btTextLeft"  data-width="12"><div class="rowItemContent" ><div class="rowItemContentInner"><div class="btText" ><p>Maecenas enim arcu, pharetra pharetra rutrum ac, condimentum vel nulla. Duis risus diam, consectetur sed purus in, ullamcorper vulputate eros. Aliquam felis neque, posuere vel purus eu, dapibus mattis dolor. Nam maximus elit augue, eu ornare tortor feugiat eget.</p>

</div></div></div></div></div></div></div></div></div></section>

		</div><!-- /boldthemes_content -->
 
	</div><!-- /contentHolder -->
</div>


<?php include'footer.php';?>