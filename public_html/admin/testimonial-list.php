<?php ob_start();?>
<?php include'header.php';?>
<?php include'config.php';?>
<?php 

if($_REQUEST['edit'])
{
    header("location:exclusive_edit.php?id=$_REQUEST[edit]");
}
if($_REQUEST['delete'])
{
    $id=$_REQUEST['delete'];
    mysqli_query($con, "delete from feedback where id='$id'");
}
?>
 <section>

    <?php include'sidebar.php';?><!-- leftpanel -->

  <div class="mainpanel">

    <div class="contentpanel">

      <ol class="breadcrumb breadcrumb-quirk">
        <li><a href="home.php"><i class="fa fa-home mr5"></i> Home</a></li>
        <li><a href="#">Feedback</a></li>
      </ol>

      <div class="panel">
        <div class="panel-heading">
          <h4 class="panel-title">Feedback</h4>
		 
        </div>
        <div class="panel-body">
          <div class="table-responsive">
            <table class="table nomargin">
              <thead>
                <tr>
				<th>S.No.</th>
                 <th>Name</th>
				 <th>Photo</th>
				<th>Email Id</th>
				<th>Comment</th>
                <th></th>
                </tr>
              </thead>
              <tbody>
                			 <?php 
    $sql_cmp=mysqli_query($con, "select * from feedback order by id ASC");
    $count=1;
    while($data_cmp=mysqli_fetch_array($sql_cmp))
    {
    ?>
				<tr>
	
                <td><?php echo $count; ?></td>
				<td><?php echo $data_cmp['name']; ?></td>
				<td><img src="galleryphoto/<?php echo $data_cmp['photo']; ?>" style="width:150px;height:70px;" /></td>
				<td><?php echo $data_cmp['email']; ?></td>
				<td><?php echo $data_cmp['comment']; ?></td>
				
                 <td>
				    <form method="post">
                  <button class="btn btn-success" type="submit" name="ap" value="<?php echo $data_cmp['id']; ?>">Approve</button><br />
                      <button class="btn btn-success" type="submit" name="delete" value="<?php echo $data_cmp['id']; ?>" style="margin-top: 10%;">Delete</button>
                </form>
                   
                  </td>
				   
                </tr>
               <?php $count++; } ?>
              </tbody>
            </table>
          </div><!-- table-responsive -->
        </div>
      </div><!-- panel -->

    </div><!-- contentpanel -->
  </div><!-- mainpanel -->

</section>

<script src="lib/jquery/jquery.js"></script>
<script src="lib/jquery-ui/jquery-ui.js"></script>
<script src="lib/bootstrap/js/bootstrap.js"></script>
<script src="lib/jquery-toggles/toggles.js"></script>

<script src="js/quirk.js"></script>
<script>
$(document).ready(function() {

  'use strict';

  $('.table tr td:first-child input[type=checkbox]').each(function() {
    checkRow($(this));
  });

  $('.table tr td:first-child input[type=checkbox]').click(function() {
    checkRow($(this));
  });

  function checkRow(row) {
    if(row.is(':checked')) {
      row.closest('tr').addClass('info');
    } else {
      row.closest('tr').removeClass('info');
    }
  }


});
</script>
</body>

<!-- Mirrored from themepixels.com/demo/webpage/quirk/templates/basic-tables.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 26 Oct 2015 06:44:28 GMT -->
</html>
