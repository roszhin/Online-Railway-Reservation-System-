<?php
    session_start();
    include('assets/inc/config.php');
    //date_default_timezone_set('Africa /Nairobi');
    include('assets/inc/checklogin.php');
    check_login();
    $aid=$_SESSION['pass_id'];
    
    if(isset($_POST['Book_Train']))
    {
            $pass_train_number = $_POST['pass_train_number'];
            $pass_train_name = $_POST['pass_train_name'];
            $pass_dep_station = $_POST['pass_dep_station'];
            $pass_dep_time = $_POST['pass_dep_time'];
            $pass_arr_station = $_POST['pass_arr_station'];
            $pass_train_fare = $_POST['pass_train_fare'];
            $pass_seat_quantity = $_POST['pass_seat_quantity'];
            
            // Get train ID from URL
            $train_id = $_GET['id'];
            
            // First, check if enough seats are available
            $check_seats_query = "SELECT passengers FROM orrs_train WHERE id = ?";
            $check_seats_stmt = $mysqli->prepare($check_seats_query);
            $check_seats_stmt->bind_param('i', $train_id);
            $check_seats_stmt->execute();
            $check_seats_result = $check_seats_stmt->get_result();
            $train_data = $check_seats_result->fetch_object();
            
            if($train_data) {
                $available_seats = $train_data->passengers;
                
                // Check if requested seats are available
                if($pass_seat_quantity > $available_seats) {
                    $err = "Sorry, only $available_seats seats are available. Please reduce your quantity.";
                } else {
                    // Calculate total fare
                    $total_fare = $pass_train_fare * $pass_seat_quantity;
                    
                    // Generate a unique payment code
                    $pass_fare_payment_code = 'TNKL' . rand(100000, 999999);
                    
                    // Start transaction
                    $mysqli->begin_transaction();
                    
                    try {
                        // Update passenger table
                        $query="UPDATE orrs_passenger SET pass_train_number = ?, pass_train_name = ?, pass_dep_station = ?, pass_dep_time = ?, pass_arr_station = ?, pass_train_fare = ?, pass_fare_payment_code = ?, pass_seat_quantity = ? WHERE pass_id=?";
                        $stmt = $mysqli->prepare($query);
                        $stmt->bind_param('sssssssii', $pass_train_number, $pass_train_name, $pass_dep_station, $pass_dep_time, $pass_arr_station, $pass_train_fare, $pass_fare_payment_code, $pass_seat_quantity, $aid);
                        $stmt->execute();
                        
                        // Update available seats in train table
                        $new_seat_count = $available_seats - $pass_seat_quantity;
                        $update_seats_query = "UPDATE orrs_train SET passengers = ? WHERE id = ?";
                        $update_seats_stmt = $mysqli->prepare($update_seats_query);
                        $update_seats_stmt->bind_param('ii', $new_seat_count, $train_id);
                        $update_seats_stmt->execute();
                        
                        // Also insert into tickets table for proper booking record
                        $passenger_query = "SELECT pass_fname, pass_lname, pass_email, pass_addr FROM orrs_passenger WHERE pass_id=?";
                        $passenger_stmt = $mysqli->prepare($passenger_query);
                        $passenger_stmt->bind_param('i', $aid);
                        $passenger_stmt->execute();
                        $passenger_result = $passenger_stmt->get_result();
                        $passenger_data = $passenger_result->fetch_object();
                        
                        if($passenger_data) {
                            $pass_name = $passenger_data->pass_fname . ' ' . $passenger_data->pass_lname;
                            $pass_email = $passenger_data->pass_email;
                            $pass_addr = $passenger_data->pass_addr;
                            
                            $ticket_query = "INSERT INTO orrs_train_tickets (pass_name, pass_email, pass_addr, train_name, train_no, train_dep_stat, train_arr_stat, train_fare, total_fare, seat_quantity, fare_payment_code, confirmation) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending')";
                            $ticket_stmt = $mysqli->prepare($ticket_query);
                            $ticket_stmt->bind_param('sssssssssis', $pass_name, $pass_email, $pass_addr, $pass_train_name, $pass_train_number, $pass_dep_station, $pass_arr_station, $pass_train_fare, $total_fare, $pass_seat_quantity, $pass_fare_payment_code);
                            $ticket_stmt->execute();
                        }
                        
                        // Commit transaction
                        $mysqli->commit();
                        
                        $succ = "Train Reserved Successfully! $pass_seat_quantity seat(s) booked. Total Amount: ₹$total_fare. Please Proceed To Check Out. Your Payment Code: " . $pass_fare_payment_code;
                        // Store success message in session for redirect page
                        $_SESSION['booking_success'] = $succ;
                        $_SESSION['payment_code'] = $pass_fare_payment_code;
                        $_SESSION['seat_quantity'] = $pass_seat_quantity;
                        $_SESSION['total_fare'] = $total_fare;
                        
                    } catch (Exception $e) {
                        // Rollback transaction on error
                        $mysqli->rollback();
                        $err = "Booking failed. Please try again.";
                    }
                }
            } else {
                $err = "Train not found. Please try again.";
            }
    }
?>
<!DOCTYPE html>
<html lang="en">
<!--Head-->
<?php include('assets/inc/head.php');?>
<!--End Head-->
  <body>
    <div class="be-wrapper be-fixed-sidebar ">
    <!--Navigation Bar-->
      <?php include('assets/inc/navbar.php');?>
      <!--End Navigation Bar-->

      <!--Sidebar-->
      <?php include('assets/inc/sidebar.php');?>
      <!--End Sidebar-->
      <div class="be-content">
        <div class="page-head">
          <h2 class="page-head-title">Book Train </h2>
          <nav aria-label="breadcrumb" role="navigation">
            <ol class="breadcrumb page-head-nav">
              <li class="breadcrumb-item"><a href="pass-dashboard.php">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="#">Book Train</a></li>
              <li class="breadcrumb-item active">Reserve Seat</li>
            </ol>
          </nav>
        </div>
            <?php if(isset($succ)) {?>
                                <!--This code for injecting an alert-->
                <script>
                            setTimeout(function () 
                            { 
                                swal({
                                    title: "Success!",
                                    text: "<?php echo $succ;?>",
                                    type: "success",
                                    showConfirmButton: true
                                }).then(function() {
                                    window.location.href = "pass-confirm-ticket.php";
                                });
                            },
                                100);
                </script>

        <?php } ?>
        <?php if(isset($err)) {?>
        <!--This code for injecting an alert-->
                <script>
                            setTimeout(function () 
                            { 
                                swal("Failed!","<?php echo $err;?>!","Failed");
                            },
                                100);
                </script>

        <?php } ?>
        <div class="main-content container-fluid">
        <?php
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
          <div class="row">
            <div class="col-md-12">
              <div class="card card-border-color card-border-color-success">
                <div class="card-header card-header-divider"><span class="card-subtitle">Fill All Details</span></div>
                <div class="card-body">
                  <form method ="POST">
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3"> First Name</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly name="pass_fname" value="<?php echo $row->pass_fname;?>" id="inputText3" type="text">
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3"> Last Name</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly name="pass_lname" value="<?php echo $row->pass_lname;?>" id="inputText3" type="text">
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3"> Phone Number</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly name="pass_phone" value="<?php echo $row->pass_phone;?>" id="inputText3" type="text">
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3"> Address</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly name="pass_addr" value="<?php echo $row->pass_addr;?>" id="inputText3" type="text">
                      </div>
                    </div>

                    <!--Lets get the details of one single train using its Train Id 
                    and pass it to this user instance-->
                    <?php
                        $id=$_GET['id'];
                        $ret="select * from orrs_train where id=?";
                        $stmt= $mysqli->prepare($ret) ;
                        $stmt->bind_param('i',$id);
                        $stmt->execute() ;//ok
                        $res=$stmt->get_result();
                        //$cnt=1;
                        while($row=$res->fetch_object())
                    {
                    ?>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3">Train Number</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly name="pass_train_number" value="<?php echo $row->number;?>" id="inputText3" type="text">
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3">Train Name</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly name="pass_train_name" value="<?php echo $row->name;?>" id="inputText3" type="text">
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3">Departure</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly name="pass_dep_station" value="<?php echo $row->current;?>" id="inputText3" type="text">
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3"> Arrival </label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly name="pass_arr_station" value="<?php echo $row->destination;?>" id="inputText3" type="text">
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3"> Departure Time</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly name="pass_dep_time" value="<?php echo $row->time;?>" id="inputText3" type="text">
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3">Train Fare (Per Seat)</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly name="pass_train_fare" value="<?php echo $row->fare;?>"  id="inputText3" type="text">
                      </div>
                    </div>
                    
                    <!-- New Seat Quantity Field -->
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="pass_seat_quantity">Number of Seats</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <select class="form-control" name="pass_seat_quantity" id="pass_seat_quantity" required onchange="calculateTotal()">
                          <?php
                          // Get available seats for this train
                          $train_id = $_GET['id'];
                          $seat_query = "SELECT passengers FROM orrs_train WHERE id = ?";
                          $seat_stmt = $mysqli->prepare($seat_query);
                          $seat_stmt->bind_param('i', $train_id);
                          $seat_stmt->execute();
                          $seat_result = $seat_stmt->get_result();
                          $seat_data = $seat_result->fetch_object();
                          $available_seats = $seat_data ? $seat_data->passengers : 0;
                          
                          // Generate options based on available seats
                          for($i = 1; $i <= min(6, $available_seats); $i++) {
                              echo "<option value='$i'>$i Seat" . ($i > 1 ? 's' : '') . "</option>";
                          }
                          
                          // If no seats available
                          if($available_seats == 0) {
                              echo "<option value='0' disabled selected>No seats available</option>";
                          }
                          ?>
                        </select>
                        <small class="form-text text-muted">Available seats: <span id="available_seats_count"><?php echo $available_seats; ?></span></small>
                      </div>
                    </div>
                    
                    <!-- Total Fare Display -->
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right">Total Fare</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <div class="form-control" id="total_fare_display">₹<?php echo $row->fare;?></div>
                        <input type="hidden" id="base_fare" value="<?php echo $row->fare;?>">
                      </div>
                    </div>
                    <!--End TRain  isntance-->
                    <?php }?>

                    <div class="col-sm-6">
                        <p class="text-right">
                          <?php if($available_seats > 0): ?>
                            <input class="btn btn-space btn-outline-success" value ="Book Train" name = "Book_Train" type="submit">
                          <?php else: ?>
                            <input class="btn btn-space btn-outline-success" value ="Book Train" name = "Book_Train" type="submit" disabled>
                          <?php endif; ?>
                          <button class="btn btn-space btn-outline-danger">Cancel</button>
                        </p>
                    </div>
                  </form>
                </div>
              </div>
            </div>
       
        <?php }?>
        
        </div>
        <!--footer-->
        <?php include('assets/inc/footer.php');?>
        <!--EndFooter-->
      </div>

    </div>
    <script src="assets/lib/jquery/jquery.min.js" type="text/javascript"></script>
    <script src="assets/lib/perfect-scrollbar/js/perfect-scrollbar.min.js" type="text/javascript"></script>
    <script src="assets/lib/bootstrap/dist/js/bootstrap.bundle.min.js" type="text/javascript"></script>
    <script src="assets/js/app.js" type="text/javascript"></script>
    <script src="assets/lib/jquery-ui/jquery-ui.min.js" type="text/javascript"></script>
    <script src="assets/lib/jquery.nestable/jquery.nestable.js" type="text/javascript"></script>
    <script src="assets/lib/moment.js/min/moment.min.js" type="text/javascript"></script>
    <script src="assets/lib/datetimepicker/js/bootstrap-datetimepicker.min.js" type="text/javascript"></script>
    <script src="assets/lib/select2/js/select2.min.js" type="text/javascript"></script>
    <script src="assets/lib/select2/js/select2.full.min.js" type="text/javascript"></script>
    <script src="assets/lib/bootstrap-slider/bootstrap-slider.min.js" type="text/javascript"></script>
    <script src="assets/lib/bs-custom-file-input/bs-custom-file-input.js" type="text/javascript"></script>
    <script type="text/javascript">
      $(document).ready(function(){
      	//-initialize the javascript
      	App.init();
      	App.formElements();
        
        // Check if no seats available and disable form
        var availableSeats = <?php echo $available_seats; ?>;
        if(availableSeats == 0) {
          $('form').find('input, select, button').not('.btn-danger').prop('disabled', true);
          $('#pass_seat_quantity').after('<div class="alert alert-warning mt-2">No seats available for booking.</div>');
        }
      });
      
      function calculateTotal() {
          var baseFare = parseInt(document.getElementById('base_fare').value);
          var quantity = parseInt(document.getElementById('pass_seat_quantity').value);
          var totalFare = baseFare * quantity;
          document.getElementById('total_fare_display').innerText = '₹' + totalFare;
      }
    </script>
  </body>

</html>