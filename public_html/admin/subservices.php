<?php include'header.php';?>
<?php include'config.php';?>
<?php 

if($_REQUEST['btnupdate'])
{
    $name=$_REQUEST['name'];
	$title1=$_REQUEST['title1'];
    $photo=$_FILES['photo'];
    $photo_image_name=$photo['name'];
    $photo_tmp_name=$photo['tmp_name'];
    $target="galleryphoto/$photo_image_name";
    $description=$_REQUEST['description'];
	
	$subid = mysqli_query($con, "select * from services where sub_menu_id='$name' order by title1 asc");
	while($id=mysqli_fetch_array($subid)){
	
	$sub_title=$id['title1'];
	}
    
    if(mysqli_query($con, "INSERT INTO `subservices` (`title1` ,`name` ,`photo` ,`description`,`sub_menu_id`)VALUES ('$sub_title','$title1','$photo_image_name','$description','$name')"))
    {
	echo "<script language='javascript'>alert('Successfully Updated !');window.location = 'subservices-list.php';</script>";
        move_uploaded_file($photo_tmp_name,$target);
		
      
    }
}

?>
<section>

  <?php include'sidebar.php';?><!-- leftpanel -->

  <div class="mainpanel">

    <div class="contentpanel">

      <ol class="breadcrumb breadcrumb-quirk">
        <li><a href="index.php"><i class="fa fa-home mr5"></i> Home</a></li>
      
      </ol>

      <div class="row">

        <div class="col-md-12">
          <div class="panel">
              <div class="panel-heading nopaddingbottom">
                <h4 class="panel-title">SubProducts</h4>
              </div>
              <div class="panel-body">
                
                    <form method="post" enctype="multipart/form-data">
                  <div class="form-group">
                    <label class="col-sm-1 control-label">SubProducts</label>
                    <div class="col-sm-4">
                     <select name="name" style="padding:10px;">
					 <option>Select SubProducts</option>
					 <?php
					 $wql=mysqli_query($con, "select * from services");
					 while($sab=mysqli_fetch_array($wql)){
					 ?>
					 <option value="<?php echo $sab['sub_menu_id'];?>"><?php echo $sab['title'];?></option>
					 <?php }?>
					 </select>
                    </div>
					   <label class="col-sm-2 control-label">Name</label>
                    <div class="col-sm-4">
                      <input type="text" name="title1" class="form-control" placeholder="Name" required />
                    </div>
					
                  </div>
				  
				  <br />

                  <div class="form-group" style="margin-top: 6%;">
                      <label class="col-sm-2 control-label">Photo</label>
                    <div class="col-sm-4">
                      <input type="file" name="photo" class="form-control" placeholder="Title" required />
                    </div>
				</div><br />

<div class="form-group" style="margin-top: 6%;">
                    <label class="col-sm-3 control-label">Description<span class="text-danger"></span></label>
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
                  <div class="row">
                    <div class="col-sm-9 col-sm-offset-3" style="margin-top: 3%;">
					
                  <input type="submit" name="btnupdate" value="Submit" style="color: #ffffff;background-color: #259dab;border: #259dab;padding: 10px 12px 9px;">
                     </div>
                  </div>

                </form>
              </div><!-- panel-body -->
          </div><!-- panel -->

        </div><!-- col-md-6 -->

        <!-- col-md-6 -->

      </div><!--row -->

      <!-- row-->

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
