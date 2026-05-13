<?php   @session_start();
      
	     $con = mysqli_connect("localhost","root","");
		 mysqli_select_db($con, "admin_panel");

        $page_id=$_SESSION['page_id']=$_REQUEST['id'];
		 
		 
	 
	 $sql=mysqli_query($con, "select * from page_data where page_id='$page_id'");
		 $num_row=mysqli_num_rows($sql);
	 if($num_row == 1)
		 {
	   $aa=mysqli_fetch_array($sql);
		   
		   $data = $aa['page'];
		 
		 }
		 else
	 {
		  $data = "Write Your Message This Page.....";
	 }
	 
	  
		 
		 
		 

 ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<!--
Copyright (c) 2003-2011, CKSource - Frederico Knabben. All rights reserved.
For licensing, see LICENSE.html or http://ckeditor.com/license
-->
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
	<title>Creating CKEditor Instances &mdash; CKEditor Sample</title>
	<meta content="text/html; charset=utf-8" http-equiv="content-type"/>
	<link href="../sample.css" rel="stylesheet" type="text/css"/>
</head>
<body>
 
	<form action="../sample_posteddata.php" method="post">
		 
		<p>
		<?php
			// Include the CKEditor class.
			include_once "../../ckeditor.php";
			// The initial value to be displayed in the editor.
			$initialValue = $data;
			// Create a class instance.
			$CKEditor = new CKEditor();
			// Path to the CKEditor directory, ideally use an absolute path instead of a relative dir.
			//   $CKEditor->basePath = '/ckeditor/'
			// If not set, CKEditor will try to detect the correct path.
			$CKEditor->basePath = '../../';
			// Create a textarea element and attach CKEditor to it.
			$CKEditor->editor("editor1", $initialValue);
		?>
			<input type="submit" value="Submit"/>
		</p>
	</form>
	 
</body>
</html>
