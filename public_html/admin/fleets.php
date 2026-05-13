<?php include'header.php';?>
<?php include'config.php';?>
<?php 

if($_REQUEST['submit'])
{
    $title=$_REQUEST['title'];
    $name=$_REQUEST['name'];
	$metatitle=$_REQUEST['metatitle'];
    $manufacture=$_REQUEST['manufacture'];
	$air=$_REQUEST['air'];
    $seat=$_REQUEST['seat'];
	$km=$_REQUEST['description'];
  $photo1= $_FILES['photo1']['name'];
                                {
                                    $path='galleryphoto/';
                                    if(($_FILES['photo1']['type'] == 'image/jpeg' || 'image/png'))
                                    {
                                	if($_FILES['photo1']['size'] < 10000000)
                                        {
                                	move_uploaded_file($_FILES['photo1']['tmp_name'], $path.$_FILES['photo1']['name']);
                                	$_FILES['photo1']['name'].' has been uploaded.\n';
                                        }
                                    else
                                    {
                                        echo 'The uploaded file size greater than 10Mb. Failed to upload the file.';
                                    }
                                    }
		
                                    else
                                    {
                                    echo 'The uploaded file is not in mpeg format. Failed to upload the file.';
                               }	
                               }
                 
						
    if(mysqli_query($con, "INSERT INTO `fleets` (`title`, `name`, `metatitle`, `manufacture`, `air`, `seat`, `km`, `photo`) VALUES ('$title', '$name', '$metatitle', '$manufacture', '$air', '$seat', '$km', '$photo1');"))
    {
	echo "<script language='javascript'>alert('Successfully Updated !');window.location = 'fleets-list.php';</script>";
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
                <h4 class="panel-title">Fleets Detail</h4>
               </div>
              <div class="panel-body">
                <hr>
                <form id="basicForm"  class="form-horizontal" method="post" enctype="multipart/form-data">
                  <div class="form-group">
                    <label class="col-sm-1 control-label">Title </label>
                    <div class="col-sm-4">
                      <select name="title" style="padding:10px;">
					  <option>Select Fleet</option>
					  <?php 
					  $row=mysqli_query($con, "select * from fleetlist");
					  while($sql=mysqli_fetch_array($row))
					  {
					  
					  ?>
					  <option value="<?php echo $sql['title'];?>"><?php echo $sql['name'];?></option>
					  <?php }?>
					  </select>
                    </div>
				 </div>
				 <div class="form-group">
                    <label class="col-sm-1 control-label" style="width: 10%;">Metatitle</label>
                    <div class="col-sm-4">
                      <input type="text" name="metatitle" class="form-control" />
                    </div>
					
                  </div>

                  <div class="form-group">
                    <label class="col-sm-1 control-label" style="width: 10%;">Name </label>
                    <div class="col-sm-4">
                      <input type="text" name="name" class="form-control" />
                    </div>
				 </div>

                  <!--<div class="form-group">
                    <label class="col-sm-1 control-label" style="width: 10%;">Manufacture</label>
                    <div class="col-sm-4">
                      <input type="text" name="manufacture" class="form-control" />
                    </div>
					
                  </div>-->
				  <div class="form-group">
                    <label class="col-sm-1 control-label" style="width: 10%;">Air Condisoner</label>
                    <div class="col-sm-4">
                      <select name="air" style="padding:10px;">
					  <option>Select</option>
					  <option>Yes</option>
					  <option>No</option>
					  </select>
                    </div>
				
                  </div>
				  <div class="form-group">
                    <label class="col-sm-1 control-label" style="width: 10%;">Seat Capacity</label>
                    <div class="col-sm-4">
                      <input type="text" name="seat" class="form-control" />
                    </div>
				
                  </div>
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

$initialValue = "$data1[description]";

$code = $CKEditor->editor("description", $initialValue);
echo $code;
?>
                    </div>
				
                  </div>
				  <div class="form-group">
                    <label class="col-sm-1 control-label" style="width: 10%;">Photo</label>
                    <div class="col-sm-4">
                      <input type="file"  name="photo1"/> 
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
