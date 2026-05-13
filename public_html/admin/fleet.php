<?php include'header.php';?>
<?php

include_once 'session.php';
include_once 'config.php';

if(isset($_POST['btnupdate']))
{
	$name = mysqli_real_escape_string($con, $_POST['name']);
	$title = mysqli_real_escape_string($con, $_POST['title']);
	
	if(mysqli_query($con, "INSERT INTO fleetlist(name,title) VALUES('$name','$title')"))
	{
		?>
        <script language='javascript'>alert('Successfully Updated !');window.location = 'fleet-list.php';</script>
        <?php
	}
	else
	{
		?>
        <script>alert('error while registering you...');</script>
        <?php
	}
}
?>
<section>

  <?php include'sidebar.php';?><!-- leftpanel -->

  <div class="mainpanel">

    <div class="contentpanel">

      <ol class="breadcrumb breadcrumb-quirk">
        <li><a href="home.php"><i class="fa fa-home mr5"></i> Home</a></li>
        <li>Fleet List</li>
       
      </ol>

      <div class="row">

        <div class="col-md-12">
          <div class="panel">
              <div class="panel-heading nopaddingbottom">
                <h4 class="panel-title">Fleet List</h4>
               </div>
              <div class="panel-body">
                <hr>
                <form id="basicForm"  class="form-horizontal" method="post" enctype="multipart/form-data">
                  
                  <div class="form-group">
                    <label class="col-sm-1 control-label" style="width: 10%;">Name<span class="text-danger"></span></label>
                    <div class="col-sm-4">
                      <input type="text" name="name" class="form-control"/>
                    </div>
				 </div>
				 
				 <div class="form-group">
                    <label class="col-sm-1 control-label" style="width: 10%;">Meta Title<span class="text-danger"></span></label>
                    <div class="col-sm-4">
                      <input type="text" name="title" class="form-control"/>
                    </div>
				 </div>
				  
				  <hr>

                  <div class="row">
                    <div class="col-sm-9 col-sm-offset-3">
                        <input type="submit" class="" value="Submit" name="btnupdate" style="color: #ffffff;background-color: #259dab;border-color: transparent;width: 20%;padding: 8px 0px 8px;">
						
                     
					 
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
