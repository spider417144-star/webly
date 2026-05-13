<?php @session_start();
        $con = mysqli_connect("localhost","mother_society","vW%eafp=pc?+");
		mysqli_select_db($con, "mother_admin");
     
	 
	 $data=$_REQUEST['second'];
	  echo  $page_id=$_SESSION['page_id'];
		
		 
	  
	    $sql=mysqli_query($con, "insert into page_data (page_id,page) values ('$page_id','$data')");
		
		 
		 $msg="Page Successful Update..";
		 
	print("<script>window.location='../../main.php?cmd=static_page&msg=$msg'</script>");


 ?>
