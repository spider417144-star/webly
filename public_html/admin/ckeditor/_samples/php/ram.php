<?php
        $con = mysqli_connect("localhost","mother_society","vW%eafp=pc?+");
		mysqli_select_db($con, "mother_admin");
     
	 
	    echo $data=$_REQUEST['second'];
		$page_id=$_REQUEST['page_id'];
		
		 
	  
	     $sql=mysqli_query($con, "select * from page_data (page_id,data) values ('$page_id','$data')");
	 


 ?>
