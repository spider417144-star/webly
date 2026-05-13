<?php include'header.php';?>
<?php include'admin/config.php'?>
<?php
$id=$_REQUEST['id'];
                                            $sql35=mysqli_query($con, "select * from packages where id='$id'");
                                          $data35=mysqli_fetch_array($sql35);
                                            ?>
<div class="btContentWrap btClear" style="padding-top: 195px;">
				<div class="btContentHolder">
						<div class="btContent">
			<section id="bt_section57442d9142a94" class="boldSection btDivider bottomSpaced gutter inherit"><div class="port"><div class="boldCell"><div class="boldCellInner"><div class="boldRow "><div class="boldRowInner"><div class="rowItem col-md-8 col-ms-12 btTextLeft" data-width="8"><div class="rowItemContent"><div class="rowItemContentInner"><header class="header btClear extralarge btDash bottomDash  btHeadlineDefaultColor btBottomDashAccentColor"><div class="dash"><h1><span class="headline"><?php echo $data35['package'];?></span></h1></div>
			</header></div></div></div>
			<div class="rowItem col-md-4 col-ms-12 btTextLeft" data-width="4"><div class="rowItemContent"><div class="rowItemContentInner"></div></div></div></div></div><div class="boldRow "><div class="boldRowInner">
			
				
			
			<div class="rowItem col-md-3 col-sm-6 col-ms-12 btTextLeft" data-width="3">
			<div class="rowItemContent"><div class="rowItemContentInner"><div class="bpgPhoto "> 
					<a href="#" target="_self"></a>
					<div class="boldPhotoBox"><div class="bpbItem"><div class="btImage">
					<img src="admin/packagephoto/<?php echo $data35['photo'];?>" style="height:160px;"></div></div></div>
					</div>
					</div></div></div>
					
					<div class="rowItem col-md-3 col-sm-6 col-ms-12 btTextLeft" data-width="3">
			<div class="rowItemContent"><div class="rowItemContentInner"><div class="bpgPhoto "> 
					<a href="#" target="_self"></a>
					<div class="boldPhotoBox"><div class="bpbItem"><div class="btImage">
					<img src="admin/packagephoto/<?php echo $data35['photo2'];?>" style="height:160px;"></div></div></div>
					</div>
					</div></div></div>
					<?php
					if($data35['photo3'])
					{
					?>
					<div class="rowItem col-md-3 col-sm-6 col-ms-12 btTextLeft" data-width="3">
			<div class="rowItemContent"><div class="rowItemContentInner"><div class="bpgPhoto "> 
					<a href="#" target="_self"></a>
					<div class="boldPhotoBox"><div class="bpbItem"><div class="btImage">
					<img src="admin/packagephoto/<?php echo $data35['photo3'];?>" style="height:160px;"></div></div></div>
					</div>
					</div></div></div>
					<?php }?>
					
					<?php
					if($data35['photo4'])
					{
					?>
					<div class="rowItem col-md-3 col-sm-6 col-ms-12 btTextLeft" data-width="3">
			<div class="rowItemContent"><div class="rowItemContentInner"><div class="bpgPhoto "> 
					<a href="#" target="_self"></a>
					<div class="boldPhotoBox"><div class="bpbItem"><div class="btImage">
					<img src="admin/packagephoto/<?php echo $data35['photo4'];?>" style="height:160px;"></div></div></div>
					</div>
					</div></div></div>
					<?php }?>
				</div></div>
				<p><?php echo $data35['description'];?></p>
				</div></div></div></section>		</div><!-- /boldthemes_content -->
 
	</div><!-- /contentHolder -->
</div>



<?php include'footer.php';?>