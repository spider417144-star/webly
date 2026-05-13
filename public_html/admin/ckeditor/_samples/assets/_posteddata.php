<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<?php
 /* echo
Copyright (c) 2003-2011, CKSource - Frederico Knabben. All rights reserved.
For licensing, see LICENSE.html or http://ckeditor.com/license
*/
?>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<link type="text/css" rel="stylesheet" href="sample.css" />
</head>
<body>
	 
	<form method="post" action="ram.php">
	<table border="1" cellspacing="0"   width="80%">
		 
		 
			<tr>
				 
				<th style="font-size:24px; color:#0099CC;">My C.K. Editor </th>
			</tr>
	 
<?php

if ( isset( $_POST ) )
	$postArray = &$_POST ;			// 4.1.0 or later, use $_POST
else
	$postArray = &$HTTP_POST_VARS ;	// prior to 4.1.0, use HTTP_POST_VARS

foreach ( $postArray as $sForm => $value )
{
	if ( get_magic_quotes_gpc() )
		$postedValue = htmlspecialchars( stripslashes( $value ) ) ;
	else
		$postedValue = htmlspecialchars( $value ) ;

?>
		<tr>
			 <input  type="hidden"  value="<?php echo $sForm?>" name="first" /> 
			<td width="500"><textarea rows="20" cols="230" name="second"><?php echo $postedValue?></textarea></td>
		</tr>
	<?php
}
?>

<tr><td colspan="10" align="center"><input type="submit"   value="     Submit Page Design    " /></td></tr>
	</table>
	</form>
	 
</body>
</html>
