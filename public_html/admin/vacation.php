<?php include'header.php';?>
<?php include'config.php';?>
<?php 
error_reporting(0); 
$hid_val=$_REQUEST['hid_val'];
if($hid_val=="6")
{

$naam=$_REQUEST['naam'];
$metatitle=$_REQUEST['metatitle'];
$title=$_REQUEST['title'];
$duration=$_REQUEST['duration'];
$description=$_REQUEST['description'];

if(isset($_FILES['images']['name'])):
  define ("MAX_SIZE","4000");
  for($i=0; $i<count($_FILES['images']['name']); $i++)  {
  $size=filesize($_FILES['images']['tmp_name'][$i]);    
  if($size < (MAX_SIZE*2048)):    
   $path = "galleryphoto/";
   $name = $_FILES['images']['name'][$i];
   $size = $_FILES['images']['size'][$i];
   list($txt, $ext) = explode(".", $name);
   date_default_timezone_set ("Asia/Calcutta"); 
   $currentdate=date("d M Y");  
   $file= time().substr(str_replace(" ", "_", $txt), 0);
   $info = pathinfo($file);
   $filename = $file.".".$ext;
    if(move_uploaded_file($_FILES['images']['tmp_name'][$i], $path.$filename)) :
       mysqli_query($con, "INSERT INTO `vacation` (`naam`, `metatitle`, `title`, `duration`, `description`, `image`) VALUES ('$naam', '$metatitle', '$title', '$duration', '$description', '$filename')");
	   {
	    echo "<script language='javascript'>alert('Successfully Updated !');window.location = 'vacation-list.php';</script>";
	   }
       if($fetch):
        
       else :
         $error ='Data not inserting';
       endif;
    else :
        $error = 'File moving unsuccessful';
    endif;
  else:
     $error = 'You have exceeded the size limit!';
  endif;      
  }
else:
  $error = 'File not found!';
endif;        





}?>
<section>

  <?php include'sidebar.php';?><!-- leftpanel -->

  <div class="mainpanel">

    <div class="contentpanel">

      <ol class="breadcrumb breadcrumb-quirk">
        <li><a href="home.php"><i class="fa fa-home mr5"></i> Home</a></li>
      </ol>

      <div class="row">

        <div class="col-md-12">
          <div class="panel">
              <div class="panel-heading nopaddingbottom">
                <h4 class="panel-title">Rajasthan Vacation</h4>
               </div>
              <div class="panel-body">
                <hr>
                <form id="basicForm"  class="form-horizontal" method="post" enctype="multipart/form-data">
                  
                  <div class="form-group">
                    <label class="col-sm-1 control-label" style="width: 10%;">Name </label>
                    <div class="col-sm-4">
                      <input type="text" name="naam" class="form-control"/>
                    </div>
				 </div>

                  <div class="form-group">
                    <label class="col-sm-1 control-label" style="width: 10%;">Meta Title</label>
                    <div class="col-sm-4">
                      <input type="text" name="metatitle" class="form-control"/>
                    </div>
					
                  </div>
				  <!--<div class="form-group">
                    <label class="col-sm-1 control-label" style="width: 10%;">Itinerary</label>
                    <div class="col-sm-4">
                      <input type="text" name="title" class="form-control"/>
                    </div>
				
                  </div>-->
				  <div class="form-group">
                    <label class="col-sm-1 control-label" style="width: 10%;">Photo</label>
                    <div class="col-sm-4">
                      <input type="file"  name="images[]"  multiple="multiple" style="border-size:1px;
    border-color: #999999;" accept="image/*" /> 
                    </div>
				
                  </div>
				  
				  <input type="hidden" name="hid_val" value="6" /><!--<span style="color:#FF0000;font-size:20px;"><strong>User Can Select Multiple Images!</strong></span>-->
				 <?php /*?><div class="form-group">
                    <label class="col-sm-1 control-label" style="width: 10%;">Duration </label>
                    <div class="col-sm-4">
                     <?php
include("ckeditor/ckeditor.php");


$CKEditor = new CKEditor();
$CKEditor->returnOutput = true;
$CKEditor->basePath = 'ckeditor/';
$CKEditor->config['width'] = 600;
$CKEditor->textareaAttributes = array("cols" => 30, "rows" => 5);

$initialValue = "$data[duration]";

$code = $CKEditor->editor("duration", $initialValue);
echo $code;
?>
                    </div>
				
                  </div><?php */?>
				  <div class="form-group">
                    <label class="col-sm-1 control-label" style="width: 10%;">Description </label>
                    <div class="col-sm-4">
                     <?php
include("ckeditor/ckeditor.php");


$CKEditor = new CKEditor();
$CKEditor->returnOutput = true;
$CKEditor->basePath = 'ckeditor/';
$CKEditor->config['width'] = 600;
$CKEditor->textareaAttributes = array("cols" => 30, "rows" => 5);

$initialValue = "$data[description]";

$code = $CKEditor->editor("description", $initialValue);
echo $code;
?>
                    </div>
				
                  </div>
				  
				  <hr>

                  <div class="row">
                    <div class="col-sm-9 col-sm-offset-3">
                        <input type="submit" class="" value="Submit" name="submit" style="color: #ffffff;background-color: #259dab;border-color: transparent;width: 20%;padding: 8px 0px 8px;">
						
                   
					 
                    </div>
                  </div>

                </form>
              </div><!-- panel-body -->
          </div><!-- panel -->

        </div><!-- col-md-6 -->

      </div><!--row -->

    </div><!-- contentpanel -->

  </div><!-- mainpanel -->
</section>
<script>
function validatePassword() {
var currentPassword,newPassword,confirmPassword,output = true;

currentPassword = document.frmChange.currentPassword;
newPassword = document.frmChange.newPassword;
confirmPassword = document.frmChange.confirmPassword;

if(!currentPassword.value) {
	currentPassword.focus();
	document.getElementById("currentPassword").innerHTML = "required";
	output = false;
}
else if(!newPassword.value) {
	newPassword.focus();
	document.getElementById("newPassword").innerHTML = "required";
	output = false;
}
else if(!confirmPassword.value) {
	confirmPassword.focus();
	document.getElementById("confirmPassword").innerHTML = "required";
	output = false;
}
if(newPassword.value != confirmPassword.value) {
	newPassword.value="";
	confirmPassword.value="";
	newPassword.focus();
	document.getElementById("confirmPassword").innerHTML = "not same";
	output = false;
} 	
return output;
}
</script>
<script src="lib/jquery/jquery.js"></script>
<script src="lib/bootstrap/js/bootstrap.js"></script>
<script src="lib/jquery-toggles/toggles.js"></script>
<script src="lib/select2/select2.js"></script>
<script src="lib/jquery-validate/jquery.validate.js"></script>


<script src="js/quirk.js"></script>
<script>
$(document).ready(function(){

  'use strict';

  // Basic Form
  $('#basicForm').validate({
    highlight: function(element) {
      $(element).closest('.form-group').removeClass('has-success').addClass('has-error');
    },
    success: function(element) {
      $(element).closest('.form-group').removeClass('has-error');
    }
  });

  // Error Message In One Container
  $('#basicForm2').validate({
	 errorLabelContainer: jQuery('#basicForm2 div.error')
  });

  // With Checkboxes and Radio Buttons
  $('#basicForm3').validate({
    highlight: function(element) {
      jQuery(element).closest('.form-group').removeClass('has-success').addClass('has-error');
    },
    success: function(element) {
      jQuery(element).closest('.form-group').removeClass('has-error');
    }
  });

  // Validation with select boxes
  $('#basicForm4').validate({
    highlight: function(element) {
      jQuery(element).closest('.form-group').removeClass('has-success').addClass('has-error');
    },
    success: function(element) {
      jQuery(element).closest('.form-group').removeClass('has-error');
    }
  });

  $('.select2').select2();


});
</script>
-->
</body>

<!-- Mirrored from themepixels.com/demo/webpage/quirk/templates/form-validation.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 26 Oct 2015 06:43:29 GMT -->
</html>
