<?php
  session_start();
  include('assets/inc/config.php');
  include('assets/inc/checklogin.php');
  check_login();
  $aid=$_SESSION['pass_id'];
?>
<!DOCTYPE html>
<html lang="en">
  <!--Head-->
    <?php include('assets/inc/head.php');?>
  <!--End Head-->
  <body>
    <div class="be-wrapper be-fixed-sidebar">
    <!--Nav Bar-->
      <?php include('assets/inc/navbar.php');?>
      <!--End Navbar-->
      <!--Sidebar-->
        <?php include('assets/inc/sidebar.php');?>
      <!--End Sidebar-->
      <div class="be-content">
        <div class="page-head">
          <h2 class="page-head-title">Train Ticket</h2>
          <nav aria-label="breadcrumb" role="navigation">
            <ol class="breadcrumb page-head-nav">
              <li class="breadcrumb-item"><a href="#">Dashbaord</a></li>
              <li class="breadcrumb-item"><a href="#">Tickets</a></li>
              <li class="breadcrumb-item active">Print</li>
            </ol>
          </nav>
        </div>

        <div class="main-content container-fluid">
          <div class="row">
            <div class="col-lg-12">
              <?php
              /**
               * Get passenger and train details in single query using JOIN
               */
              $aid = $_SESSION['pass_id'];
              $ret = "SELECT p.*, t.departure_date, t.arrival_date, t.arrival_time 
                      FROM orrs_passenger p 
                      JOIN orrs_train t ON p.pass_train_number = t.number 
                      WHERE p.pass_id=?";
              $stmt = $mysqli->prepare($ret);
              $stmt->bind_param('i', $aid);
              $stmt->execute();
              $res = $stmt->get_result();
              
              if($row = $res->fetch_object()) {
                // Calculate total fare
                $seat_quantity = $row->pass_seat_quantity ? $row->pass_seat_quantity : 1;
                $total_fare = $row->pass_train_fare * $seat_quantity;
              ?>
              <!--Train Details-->
              <div id='printReceipt' class="invoice">
                <div class="row invoice-header">
                  <div class="col-sm-7">
                    <div class="invoice-logo"></div>
                  </div>
                  <div class="col-sm-5 invoice-order">
                    <span class="invoice-id">Train Ticket For</span>
                    <span class="incoice-date"><?php echo $row->pass_fname;?> <?php echo $row->pass_lname;?></span>
                  </div>
                </div>
                <div class="row invoice-data">
                  <div class="col-sm-5 invoice-person">
                    <span class="name"><?php echo $row->pass_fname;?> <?php echo $row->pass_lname;?></span>
                    <span><?php echo $row->pass_email;?></span>
                    <span><?php echo $row->pass_addr;?></span>
                  </div>
                  <div class="col-sm-2 invoice-payment-direction"></div>
                </div>
                <div class="row">
                  <div class="col-lg-12">
                    <table class="table table-bordered">
                    <thead>
                      <tr>
                        <th>Train Number</th>
                        <th>Train</th>
                        <th>Departure</th>
                        <th>Arrival</th>
                        <th>Dep. Time</th>
                        <th>Dep. Date</th>
                        <th>Arr. Date</th>
                        <th>Arr. Time</th>
                        <th>Seat Qty</th>
                        <th>Fare (Per Seat)</th>
                        <th>Total Fare</th>
                        <th>Payment Code</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td><?php echo $row->pass_train_number;?></td>
                        <td><?php echo $row->pass_train_name;?></td>
                        <td><?php echo $row->pass_dep_station;?></td>
                        <td><?php echo $row->pass_arr_station;?></td>
                        <td><?php echo $row->pass_dep_time;?></td>
                        <td><?php echo date('d-m-Y', strtotime($row->departure_date));?></td>
                        <td><?php echo date('d-m-Y', strtotime($row->arrival_date));?></td>
                        <td><?php echo date('H:i', strtotime($row->arrival_time));?></td>
                        <td class="text-center">
                          <strong><?php echo $seat_quantity; ?> Seat(s)</strong>
                        </td>
                        <td>₹<?php echo $row->pass_train_fare;?></td>
                        <td><strong>₹<?php echo $total_fare;?></strong></td>
                        <td><?php echo $row->pass_fare_payment_code;?></td>
                      </tr>
                    </tbody>
                    </table>
                  </div>
                </div>
                
                <!-- Additional Ticket Information -->
                <div class="row mt-4">
                  <div class="col-lg-12">
                    <div class="card">
                      <div class="card-body">
                        <h6>Ticket Information:</h6>
                        <ul class="list-unstyled">
                          <li><strong>Passenger:</strong> <?php echo $row->pass_fname;?> <?php echo $row->pass_lname;?></li>
                          <li><strong>Journey:</strong> <?php echo $row->pass_dep_station;?> to <?php echo $row->pass_arr_station;?></li>
                          <li><strong>Date:</strong> <?php echo date('d-m-Y', strtotime($row->departure_date));?></li>
                          <li><strong>Time:</strong> <?php echo $row->pass_dep_time;?></li>
                          <li><strong>Seats Booked:</strong> <?php echo $seat_quantity; ?></li>
                          <li><strong>Total Amount Paid:</strong> ₹<?php echo $total_fare;?></li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <hr>
              <div class="row invoice-footer">
                <div class="col-lg-12">
                  <button id="print" onclick="printContent('printReceipt');" class="btn btn-lg btn-space btn-primary">Print Ticket</button>
                  <a href="pass-dashboard.php" class="btn btn-lg btn-space btn-secondary">Back to Dashboard</a>
                </div>
              </div>
              <?php 
              } else {
                echo "<div class='alert alert-danger'>No ticket information found.</div>";
              }
              ?>
            </div>
          </div>
        </div>

    <!--footer-->
    <?php include('assets/inc/footer.php');?>
    <!--end footer-->
      </div>
      
    </div>
    <script src="assets/lib/jquery/jquery.min.js" type="text/javascript"></script>
    <script src="assets/lib/perfect-scrollbar/js/perfect-scrollbar.min.js" type="text/javascript"></script>
    <script src="assets/lib/bootstrap/dist/js/bootstrap.bundle.min.js" type="text/javascript"></script>
    <script src="assets/js/app.js" type="text/javascript"></script>
    <script type="text/javascript">
      $(document).ready(function(){
      	//-initialize the javascript
      	App.init();
      });
      
    </script>
    <!--print train ticket js-->
    <script>
      function printContent(el){
        var restorepage = $('body').html();
        var printcontent = $('#' + el).clone();
        $('body').empty().html(printcontent);
        window.print();
        $('body').html(restorepage);
        }
     </script>
  </body>

</html>