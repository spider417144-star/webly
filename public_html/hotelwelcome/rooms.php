<?php include'header.php';?>
<?php include'admin/config.php'?>
<div class="btContentWrap btClear" style="padding-top: 215px;">
					<div class = "btBlogHeaderContent"></div>				<div class="btContentHolder">
						<div class="btContent">
						<section id="bt_section5744293bdb197" class="boldSection btDivider topSpaced bottomSemiSpaced gutter inherit" style="padding-bottom:0px;">
						<div class="port"><div class="boldCell"><div class="boldCellInner"><div class="boldRow "><div class="boldRowInner btTableRow"><div class="rowItem col-md-8 col-ms-12 btTextLeft btMiddleVertical" data-width="8"><div class="rowItemContent"><div class="rowItemContentInner"><header class="header btClear extralarge btDash bottomDash  btHeadlineDefaultColor btBottomDashAccentColor">
						<div class="dash"><h1><span class="headline">Rooms & Tariff </span></h1></div></header></div></div></div><div class="rowItem col-md-4 col-ms-12 btTextLeft btMiddleVertical" data-width="4"><div class="rowItemContent"><div class="rowItemContentInner"></div></div></div></div></div></div></div></div></section>
			<?php
		
		$sql1=mysqli_query($con, "select * from packages");
		while($row1=mysqli_fetch_array($sql1))
		{
		
		?>			
			<article class="btArticleListItem animate animate-fadein animate-moveup gutter wPhoto post-266 post type-post status-publish format-standard has-post-thumbnail sticky hentry category-audio category-video tag-gallery tag-image tag-video btBlogColumnView" style="margin-top: 1%;">
			<div class="port"><div class="boldCell"><div class = "boldRow bottomExtraSmallSpaced"><div class="rowItem col-sm-12">
			<div class="rowItemContent"><div class = "btArticleListBody"><div class = "boldRow">
			
			
			<div class="rowItem  col-md-4  btTextCenter"><div class="rowItemContent"><div class="btMediaBox" ><div class="bpbItem">
			<a href="roomdetail.php?id=<?php echo $row1['id'];?>">
			<img src="admin/packagephoto/<?php echo $row1['photo'];?>" alt=""></a></div></div></div></div>
			<div class="rowItem btTextLeft  col-md-8 "><div class="rowItemContent">
			<header class="header btClear medium btDash topDash" ><div class="dash"><h3><span class="headline">
			<a href="roomdetail.php?id=<?php echo $row1['id'];?>"><?php echo $row1['package'];?></a></span></h3></div></header>
			<div class="btArticleListBodyContent">
			<p><?php echo substr($row1['description'],0,200);?></p>
			<div class="rowItem col-xs-12 col-sm-6 col-lg-2">
<div class="btBookingNext" style="background: #B71234; padding: 4px;">
<a class="btn btn-inline" href="roomdetail.php?id=<?php echo $row1['id'];?>" style="color:#fff;">Read more</a>
</div>
</div>

</div></div><!-- /rowItemContent --></div><!-- /rowItem --></div><!-- /boldRow --></div><!-- /btArticleListColumsBodyContent --></div><!-- /rowItemContent --></div><!-- /rowItem --></div><!-- /boldRow --></div><!-- boldCell --></div><!-- port --></article><!-- /articles -->
			<?php }?>
			<!-- /articles --><!-- /articles --><!-- /articles --><!-- /articles -->
			<!-- /articles -->
			<!-- /articles -->
			<!-- /articles -->
			<!-- /articles -->
			<!-- /articles --><div class="btPagination boldSection gutter"><div class="port"></div></div>
		</div><!-- /boldthemes_content -->

 
	</div><!-- /contentHolder -->
</div>



<?php include'footer.php';?>