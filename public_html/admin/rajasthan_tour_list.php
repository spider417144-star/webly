<?php ob_start();?>
<?php include'header.php';?>
<?php include'config.php';?>
<?php 

if($_REQUEST['edit'])
{
    header("location:rajasthan_tour_edit.php?id=$_REQUEST[edit]");
}
if($_REQUEST['delete'])
{
    $id=$_REQUEST['delete'];
    mysqli_query($con, "delete from rajasthanvacation where id='$id'");
}
?>
 <section>

    <?php include'sidebar.php';?><!-- leftpanel -->

  <div class="mainpanel">

    <div class="contentpanel">

      <ol class="breadcrumb breadcrumb-quirk">
        <li><a href="home.php"><i class="fa fa-home mr5"></i> Home</a></li>
        <li><a href="#">Rajasthan Tour</a></li>
      </ol>

      <div class="panel">
        <div class="panel-heading">
          <h4 class="panel-title">Rajasthan Tour</h4>
		  <a href="rajasthan_tour.php">
		  <button class="btn btn-success" type="submit" style="float: right;margin-top: -3%;">Add Tour</button>
		  </a>
        </div>
        <div class="panel-body">
          <div class="table-responsive">
            <table class="table nomargin">
              <thead>
                <tr>
				<th>S.No.</th>
                 <th>Name</th>
				  <th>Meta Title</th>
				 <th>Itinerary</th>
				 <th>Photo</th>
				<th>Duration</th>
				<th>Description</th>
                <th></th>
                </tr>
              </thead>
              <tbody>
                			 <?php 
    $sql_cmp=mysqli_query($con, "select * from rajasthanvacation order by id ASC");
    $count=1;
    while($data_cmp=mysqli_fetch_array($sql_cmp))
    {
    ?>
				<tr>
	
                <td><?php echo $count; ?></td>
				<td><?php echo $data_cmp['naam']; ?></td>
				<td><?php echo $data_cmp['metatitle']; ?></td>
				<td><?php echo $data_cmp['title']; ?></td>
				<td><img src="galleryphoto/<?php echo $data_cmp['image']; ?>" style="width:150px;height:70px;" /></td>
				<td><?php echo $data_cmp['duration']; ?></td>
				<td><?php echo $data_cmp['description']; ?></td>
				
                 <td>
				    <form method="post">
                  <button class="btn btn-success" type="submit" name="edit" value="<?php echo $data_cmp['id']; ?>">Edit</button><br />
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
