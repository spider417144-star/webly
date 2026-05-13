<?php include'header.php';?>
<?php include'admin/config.php'?>
<?php

if(@$_REQUEST['submit'])
{
$name=$_REQUEST['name'];
$email=$_REQUEST['email'];
$photo=$_FILES['photo'];
$photo_image_name=$photo['name'];
$photo_tmp_name=$photo['tmp_name'];
$target="admin/feedback/$photo_image_name";
$comment=$_REQUEST['comment'];

if(mysqli_query($con, "INSERT INTO  `feedback` (`name` ,`email` ,`photo` ,`comment`)VALUES ('$name',  '$email',  '$photo_image_name',  '$comment');"))
echo "<script language='javascript'>alert('Successfully Submit !');window.location = 'feedback.php';</script>";
{
 move_uploaded_file($photo_tmp_name, $target);
}

}
?>
<div class="btContentWrap btClear" style="padding-top: 195px;">
				<div class="btContentHolder">
						<div class="btContent">
						<section id="bt_section5744293bdb197" class="boldSection btDivider topSpaced bottomSemiSpaced gutter inherit" style="padding-bottom:0px;">
						<div class="port"><div class="boldCell"><div class="boldCellInner"><div class="boldRow "><div class="boldRowInner btTableRow"><div class="rowItem col-md-8 col-ms-12 btTextLeft btMiddleVertical" data-width="8"><div class="rowItemContent"><div class="rowItemContentInner"><header class="header btClear extralarge btDash bottomDash  btHeadlineDefaultColor btBottomDashAccentColor"><div class="dash"><h1><span class="headline">Guest Feedback </span></h1></div></header></div></div></div>
						</div></div></div></div></div></section>
			<section id="bt_section5744293bdbd79" class="boldSection btDivider topSpaced bottomSpaced gutter inherit"><div class="port"><div class="boldCell"><div class="boldCellInner"><div class="boldRow "><div class="boldRowInner btTableRow">
			
			<div class="rowItem col-md-8 col-ms-12 btTextLeft inherit btDoublePadding" data-width="8"><div class="rowItemContent" style="background-color:#f1f1f1;"><div class="rowItemContentInner"><div class="btClear btSeparator bottomSemiSpaced noBorder"><hr></div>
			<div class="btText">
			
			<form action="" method="post" class="wpcf7-form" novalidate="novalidate">

<p>Your Name (required)<br>
    <span class="wpcf7-form-control-wrap your-name">
	<input type="text" name="name" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-validates-as-required" aria-required="true" aria-invalid="false"></span> </p>
<p>Your Email (required)<br>
    <span class="wpcf7-form-control-wrap your-email">
	<input type="email" name="email" value="" size="40" class="wpcf7-form-control wpcf7-text wpcf7-email wpcf7-validates-as-required wpcf7-validates-as-email" aria-required="true" aria-invalid="false"></span> </p>
<p>Photo <br>
    <span class="wpcf7-form-control-wrap your-subject">
	<input type="file" name="photo" value="" size="40" class="wpcf7-form-control wpcf7-text" aria-invalid="false"></span> </p>
<p>Your Message<br>
    <span class="wpcf7-form-control-wrap your-message">
	<textarea name="comment" cols="40" rows="10" class="wpcf7-form-control wpcf7-textarea" aria-invalid="false"></textarea></span>
	 </p>
<p><input type="submit" name="submit" value="Submit" class="wpcf7-form-control wpcf7-submit">
</p>

</form>
			
			
			<div role="form" class="wpcf7" id="wpcf7-f32-p17-o1" lang="en-US" dir="ltr">


</div>
</div></div></div></div></div></div></div></div></div></section>
		</div><!-- /boldthemes_content -->
 
	</div><!-- /contentHolder -->
</div>







<?php include'footer.php';?>