`<?php ob_start();
 ?>
<?php include("header.php"); ?>
<?php include("config.php"); ?>
<?php

$id=$_REQUEST['id'];
$sql=mysqli_query($con, "select description,topic from text_change where id=$id");
$data=mysqli_fetch_array($sql);

if($_REQUEST['save'])
{
   $description= $_REQUEST['description'];
   
   if(mysqli_query($con, "update text_change set description='$description' where id=$id")){
      echo "<script language='javascript'>alert('Successfully Updated !');window.location = 'text-change.php';</script>";
   }
 else {
    echo "Text Successfully changed !";    
   }
   
}

?>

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
                <h4 class="panel-title">Change Content</h4>
              </div>
			  <hr />
			  <h3 style="text-align:center"><?php echo ucfirst($data['topic']);?></h3>
              <div class="panel-body">
                
                  <form method="post" enctype="multipart/form-data">
      
        Description:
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
?><br>
        <input type="submit" name="save" value="Update">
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
