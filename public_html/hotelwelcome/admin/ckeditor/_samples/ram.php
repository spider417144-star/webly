<?php @session_start();
        $con = mysqli_connect("localhost","root","");
		mysqli_select_db($con, "admin_panel");
     
	 
	    $data=$_REQUEST['second'];
        $page_id=$_SESSION['page_id'];
	
	
	  
	    $sql=mysqli_query($con, "insert into page_data (page_id,page) values ('$page_id','$data')");
		
		 
		 $msg="Page Successful insert..";
		
	print("<script>window.location='../../main.php?cmd=static_page&msg=$msg'</script>");


 ?>
