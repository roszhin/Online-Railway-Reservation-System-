<!--Start Server side code to give us and hold session-->
<?php
  session_start();
  include('assets/inc/config.php');
  include('assets/inc/checklogin.php');
  check_login();
  $aid=$_SESSION['pass_id'];
?>
<!--End Server side scriptiing-->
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
          <h2 class="page-head-title">Confirm Checkout Tickets</h2>
          <nav aria-label="breadcrumb" role="navigation">
            <ol class="breadcrumb page-head-nav">
              <li class="breadcrumb-item"><a href="pass-dashboard.php">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="">Train Tickets</a></li>
              <li class="breadcrumb-item active">Confirm Checkout</li>
            </ol>
          </nav>
        </div>

        <div class="main-content container-fluid">
          <div class="row">
            <div class="col-sm-12">
              <div class="card card-table">
              
              <?php
              /**
               * We need to get firstname or username of logged in user!!
               */         
                $aid=$_SESSION['pass_id'];
                $ret="select * from orrs_passenger where pass_id=?";
                $stmt= $mysqli->prepare($ret) ;
                $stmt->bind_param('i',$aid);
                $stmt->execute() ;//ok
                $res=$stmt->get_result();
                //$cnt=1;
                while($row=$res->fetch_object())
                 {
                    ?>
                <div class="card-header">
                  <?php echo $row->pass_fname;?> <?php echo $row->pass_lname;?> - This Is Your Booked Train Ticket. Proceed to Confirm checkout your ticket!
                  <?php if(isset($_SESSION['booking_success'])): ?>
                    <div class="alert alert-success mt-2">
                      <?php 
                        echo $_SESSION['booking_success']; 
                        unset($_SESSION['booking_success']);
                      ?>
                    </div>
                  <?php endif; ?>
                </div>
                <?php }?>             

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
                        <th>Fare (Per Seat)</th>
                        <th>Total Fare</th>
                        <th>Payment Code</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $aid=$_SESSION['pass_id'];
                      // Get only the passenger's current booking with train details including seat quantity
                      $ret="SELECT p.pass_id, p.pass_train_number, p.pass_train_name, p.pass_dep_station, 
                                   p.pass_dep_time, p.pass_arr_station, p.pass_train_fare, p.pass_fare_payment_code,
                                   p.pass_seat_quantity,
                                   t.departure_date, t.arrival_date, t.arrival_time 
                            FROM orrs_passenger p 
                            LEFT JOIN orrs_train t ON p.pass_train_number = t.number 
                            WHERE p.pass_id = ? 
                            AND p.pass_fare_payment_code != '' 
                            AND p.pass_train_number != '' 
                            GROUP BY p.pass_id";
                      $stmt= $mysqli->prepare($ret);
                      $stmt->bind_param('i',$aid);
                      $stmt->execute();
                      $res=$stmt->get_result();
                      
                      if($res->num_rows > 0) {
                          while($row=$res->fetch_object())
                          {
                            // Calculate total fare
                            $seat_quantity = $row->pass_seat_quantity ? $row->pass_seat_quantity : 1;
                            $fare_per_seat = $row->pass_train_fare;
                            $total_fare = $fare_per_seat * $seat_quantity;
                      ?>
                      <tr class="odd gradeX even gradeC odd gradeA even gradeA ">
                        <td><?php echo $row->pass_train_number;?></td>
                        <td><?php echo $row->pass_train_name;?></td>
                        <td class="center"><?php echo $row->pass_dep_station;?></td>
                        <td class="center"><?php echo $row->pass_arr_station;?></td>
                        <td class="center"><?php echo $row->pass_dep_time;?></td>
                        <td class="center"><?php echo isset($row->departure_date) ? date('d-m-Y', strtotime($row->departure_date)) : 'N/A';?></td>
                        <td class="center"><?php echo isset($row->arrival_date) ? date('d-m-Y', strtotime($row->arrival_date)) : 'N/A';?></td>
                        <td class="center"><?php echo isset($row->arrival_time) ? date('h:i A', strtotime($row->arrival_time)) : 'N/A';?></td>
                        <td class="center">
                          <span class="badge badge-primary"><?php echo $seat_quantity; ?> Seat(s)</span>
                        </td>
                        <td class="center">₹<?php echo $fare_per_seat;?></td>
                        <td class="center">
                          <strong>₹<?php echo $total_fare;?></strong>
                        </td>
                        <td class="center">
                          <code><?php echo $row->pass_fare_payment_code;?></code>
                        </td>
                        <td class="center">
                          <a href="pass-confirm-checkout-ticket.php?pass_id=<?php echo $row->pass_id;?>">
                            <button class="btn btn-sm btn-success">Confirm Payment</button>
                          </a>
                        </td>
                      </tr>
                      <?php 
                          }
                      } else {
                          echo '<tr><td colspan="13" class="text-center">No booked trains found</td></tr>';
                      }
                      ?>
                    </tbody>
                  </table>
              
                             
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