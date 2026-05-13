<?php include'header.php';?>
<?php
$_SESSION["user_id"] = "1";
if(count($_POST)>0) {
$result = mysqli_query($con, "SELECT *from tbl_user WHERE user_id='" . $_SESSION["user_id"] . "'");
$row=mysqli_fetch_array($result);
if($_POST["currentPassword"] == $row["password"]) {
mysqli_query($con, "UPDATE tbl_user set password='" . $_POST["newPassword"] . "' WHERE user_id='" . $_SESSION["user_id"] . "'");
$message = "Password Changed";
} else $message = "Current Password is not correct";
}
?>
<section>

  <?php include'sidebar.php';?><!-- leftpanel -->

  <div class="mainpanel">

    <div class="contentpanel">

      <ol class="breadcrumb breadcrumb-quirk">
        <li><a href="index.php"><i class="fa fa-home mr5"></i> Home</a></li>
      <li>Change User Password</li>
      </ol>

      <div class="row">

        <div class="col-md-9">
          <div class="panel">
              <div class="panel-heading nopaddingbottom">
                <h3>Change User Password</h3>
                <p style="text-align: center;color:red;"><?php if(isset($message)) { echo $message; } ?></p>
              </div>
              <div class="panel-body">
                
                 <form name="frmChange" method="post" action="" onSubmit="return validatePassword()">
                  <div class="form-group">
                    <label class="col-sm-3 control-label">Current Password <span class="text-danger">*</span></label>
                    <div class="col-sm-8">
                      <input type="password" name="currentPassword" class="form-control" placeholder="Current Password" required />
                    </div>
                  </div><br />

                  <div class="form-group" style="margin-top: 6%;">
                    <label class="col-sm-3 control-label">New Password <span class="text-danger">*</span></label>
                    <div class="col-sm-8">
                      <input type="password" name="newPassword" class="form-control" placeholder="New Password" required />
                    </div>
                  </div><br />

                  <div class="form-group" style="margin-top: 6%;">
                    <label class="col-sm-3 control-label">Confirm Password <span class="text-danger">*</span></label>
                    <div class="col-sm-8">
                      <input type="password" name="confirmPassword" class="form-control"  placeholder="Confirm Password" required />
                    </div>
                  </div>


                  <div class="row">
                    <div class="col-sm-3 col-sm-offset-3" style="margin-top: 6%;">
                      <button class="btn btn-success btn-quirk btn-wide mr5"  name="btnupdate" onclick="return checkform();">Submit</button>
					</div>
					
					   <div class="col-sm-3 col-sm-offset-3" style="margin-top: 6%;    margin-left: -6%;">
                 
					  <a href="home.php"><input type="button" value="Cancel" style="color: #666;border-color: #ddd;border-bottom-color: #ddd;    padding: 10px 27px 9px;"/></a>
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
