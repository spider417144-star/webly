<?php include'header.php';?>
<section>
<?php include'sidebar.php';?>
  <!-- leftpanel -->

  <div class="mainpanel">

    <!--<div class="pageheader">
      <h2><i class="fa fa-home"></i> Dashboard</h2>
    </div>-->

    <div class="contentpanel">

      <div class="row">
        
          <!-- panel -->

          <div class="panel panel-site-traffic">
            
            <div class="panel-body">
              <div class="row">
                
                
                
              </div><!-- row -->

              <div class="mb20"></div>

              <div id="basicflot" style="height: 263px"></div>

            </div><!-- panel-body -->

          </div><!-- panel -->

          <!-- row -->

          <div class="row row-col-join panel-earnings">
            <div class="col-sm-4 col-lg-3">
            <div id="datepicker-inline" class="calendar-widget"></div>
          </div>
            <div class="col-xs-9 col-sm-8 col-lg-9">
              <div class="panel">
                <div class="panel-heading">
                  <h4 class="panel-title">Earnings Graph Overview</h4>
                </div>
                <div class="panel-body">
                  <div id="line-chart" class="body-chart"></div>
                </div>
              </div>
            </div>
          </div>

          <!-- row -->

        </div><!-- col-md-9 -->
        <!-- col-md-3 -->
      </div><!-- row -->

    </div><!-- contentpanel -->

  </div><!-- mainpanel -->

</section>

<script src="lib/jquery/jquery.js"></script>
<script src="lib/jquery-ui/jquery-ui.js"></script>
<script src="lib/bootstrap/js/bootstrap.js"></script>
<script src="lib/jquery-toggles/toggles.js"></script>

<script src="lib/morrisjs/morris.js"></script>
<script src="lib/raphael/raphael.js"></script>

<script src="lib/flot/jquery.flot.js"></script>
<script src="lib/flot/jquery.flot.resize.js"></script>
<script src="lib/flot-spline/jquery.flot.spline.js"></script>

<script src="lib/jquery-knob/jquery.knob.js"></script>

<script src="js/quirk.js"></script>
<script src="js/dashboard.js"></script>
<script>
$(function(){
  $('#datepicker-inline').datepicker();
});
</script>
</body>

<!-- Mirrored from themepixels.com/demo/webpage/quirk/templates/index.html by HTTrack Website Copier/3.x [XR&CO'2014], Mon, 26 Oct 2015 06:42:33 GMT -->
</html>
