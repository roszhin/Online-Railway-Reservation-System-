<!--Start Server side code to give us and hold session-->
<?php
  session_start();
  include('assets/inc/config.php');
  include('assets/inc/checklogin.php');
  check_login();
  $aid=$_SESSION['pass_id'];
?>
<!--End Server side scriptiing-->
<!--Log on to codeastro.com for more projects!-->
<!DOCTYPE html>
<html lang="en">
<!--HeAD-->
  <?php include('assets/inc/head.php');?>
 <!-- end HEAD--> 
  <body>
    <div class="be-wrapper be-fixed-sidebar">
    <!--navbar-->
      <?php include('assets/inc/navbar.php');?>
      <!--End navbar-->
      <!--Sidebar-->
      <?php include('assets/inc/sidebar.php');?>
      <!--End Sidebar-->

      <div class="be-content">
      <div class="page-head">
          <h2 class="page-head-title">Cancel Train</h2>
          <nav aria-label="breadcrumb" role="navigation">
            <ol class="breadcrumb page-head-nav">
              <li class="breadcrumb-item"><a href="pass">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="#">Book Train</a></li>
              <li class="breadcrumb-item active">Cancel Train Booking</li>
            </ol>
          </nav>
        </div>
		<!--Log on to codeastro.com for more projects!-->
        <div class="main-content container-fluid">
          <div class="row">
            <div class="col-sm-12">
              <div class="card card-table">
                <div class="card-header">Cancel Your Train Booking</div>
                <div class="card-body">
                  <table class="table table-striped table-bordered table-hover table-fw-widget" id="table1">
                    <thead class="thead-dark">
                      <tr>
                        <th>Train Number</th>
                        <th>Train</th>
                        <th>Departure</th>
                        <th>Arrival</th>
                        <th>Dep.Time</th>
                        <th>Dep.Date</th>
                        <th>Arr.Date</th>
                        <th>Arr.Time</th>
                        <th>Seat Qty</th>
                        <th>Total Fare</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
    <?php
    $aid=$_SESSION['pass_id'];
    // Get passenger booking details
    $ret="SELECT * FROM orrs_passenger 
          WHERE pass_id = ? 
          AND pass_train_number != ''";
    $stmt= $mysqli->prepare($ret);
    $stmt->bind_param('i',$aid);
    $stmt->execute();
    $res=$stmt->get_result();
    
    if($res->num_rows > 0) {
        while($passenger=$res->fetch_object())
        {
            // Get train details
            $train_query = "SELECT departure_date, arrival_date, arrival_time 
                           FROM orrs_train 
                           WHERE number = ? LIMIT 1";
            $train_stmt = $mysqli->prepare($train_query);
            $train_stmt->bind_param('s', $passenger->pass_train_number);
            $train_stmt->execute();
            $train_res = $train_stmt->get_result();
            $train = $train_res->fetch_object();
            
            // Calculate total fare
            $seat_quantity = $passenger->pass_seat_quantity ? $passenger->pass_seat_quantity : 1;
            $total_fare = $passenger->pass_train_fare * $seat_quantity;
    ?>
    <tr class="odd gradeX even gradeC odd gradeA even gradeA ">
        <td><?php echo $passenger->pass_train_number;?></td>
        <td><?php echo $passenger->pass_train_name;?></td>
        <td class="center"><?php echo $passenger->pass_dep_station;?></td>
        <td class="center"><?php echo $passenger->pass_arr_station;?></td>
        <td class="center"><?php echo $passenger->pass_dep_time;?></td>
        <td class="center"><?php echo isset($train->departure_date) ? date('d-m-Y', strtotime($train->departure_date)) : 'N/A';?></td>
        <td class="center"><?php echo isset($train->arrival_date) ? date('d-m-Y', strtotime($train->arrival_date)) : 'N/A';?></td>
        <td class="center"><?php echo isset($train->arrival_time) ? date('h:i A', strtotime($train->arrival_time)) : 'N/A';?></td>
        <td class="center">
          <span class="badge badge-primary"><?php echo $seat_quantity; ?> Seat(s)</span>
        </td>
        <td class="center"><strong>₹<?php echo $total_fare;?></strong></td>
        <td class="center">
            <a href="pass-cancel-specific-train.php?pass_id=<?php echo $passenger->pass_id?>">
              <button class="btn btn-danger btn-sm">Cancel</button>
            </a>  
        </td>
    </tr>
    <?php 
        }
    } else {
        echo '<tr><td colspan="11" class="text-center">No booked trains found</td></tr>';
    }
    ?>
</tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
         <!--Log on to codeastro.com for more projects!-->
         <!--footer-->
         <?php include('assets/inc/footer.php');?>
         <!--End Footer-->
        </div>
      </div>
     
    </div>
    <script src="assets/lib/jquery/jquery.min.js" type="text/javascript"></script>
    <script src="assets/lib/perfect-scrollbar/js/perfect-scrollbar.min.js" type="text/javascript"></script>
    <script src="assets/lib/bootstrap/dist/js/bootstrap.bundle.min.js" type="text/javascript"></script>
    <script src="assets/js/app.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/datatables.net/js/jquery.dataTables.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/datatables.net-bs4/js/dataTables.bootstrap4.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/datatables.net-buttons/js/dataTables.buttons.min.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/datatables.net-buttons/js/buttons.flash.min.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/jszip/jszip.min.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/pdfmake/pdfmake.min.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/pdfmake/vfs_fonts.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/datatables.net-buttons/js/buttons.colVis.min.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/datatables.net-buttons/js/buttons.print.min.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/datatables.net-buttons/js/buttons.html5.min.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/datatables.net-responsive/js/dataTables.responsive.min.js" type="text/javascript"></script>
    <script src="assets/lib/datatables/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js" type="text/javascript"></script>
    <script type="text/javascript">
      $(document).ready(function(){
      	//-initialize the javascript
      	App.init();
      	App.dataTables();
      });
    </script>
  </body>

</html>