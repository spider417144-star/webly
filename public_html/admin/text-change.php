<?php ob_start();?>
<?php include'header.php';?>
<?php include'config.php';?>
<?php 

if($_REQUEST['edit'])
{
    header("location:text-edit.php?id=$_REQUEST[edit]");
}

?>
  <section>

    <?php include'sidebar.php';?><!-- leftpanel -->

  <div class="mainpanel">

    <div class="contentpanel">

      <ol class="breadcrumb breadcrumb-quirk">
        <li><a href="index.html"><i class="fa fa-home mr5"></i> Home</a></li>
        <li><a href="basic-tables.html">Tables</a></li>
        <li class="active">Basic Tables</li>
      </ol>

      <div class="panel">
        <div class="panel-heading">
          <h4 class="panel-title">Content</h4>
        </div>
        <div class="panel-body">
          <div class="table-responsive">
            <table class="table nomargin">
              <thead>
                <tr>
				<th>S.No.</th>
                 <th>Topic</th>
                  <th>Description</th>
                 <th></th>
                </tr>
              </thead>
              <tbody>
     <?php 
    $sql_text=mysqli_query($con, "select * from text_change order by topic ASC");
    $count=1;
    while($data_text=mysqli_fetch_array($sql_text))
    {
    ?>
				<tr>
	
                <td><?php echo $count; ?></td>
				<td><?php echo $data_text['topic']; ?></td>
                  <td style="text-align:justify;"><?php echo $data_text['description']; ?></td>
                  <td>
				  <form method="post">
                 <button class="btn btn-success" type="submit" name="edit" value="<?php echo $data_text['id']; ?>">Edit</button>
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
