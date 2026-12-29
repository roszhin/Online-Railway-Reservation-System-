<?php
    session_start();
    include('assets/inc/config.php');
    include('assets/inc/checklogin.php');
    check_login();
    $aid=$_SESSION['emp_id'];
    
    if(isset($_POST['add_train']))
    {
        $name = $_POST['name'];
        $route = $_POST['route'];
        $current = $_POST['current'];
        $destination = $_POST['destination'];
        $time = $_POST['time'];
        $number = $_POST['number'];
        $fare = $_POST['fare'];
        $passengers = $_POST['passengers'];
        $departure_date = $_POST['departure_date'];
        $arrival_date = $_POST['arrival_date'];
        $arrival_time = $_POST['arrival_time'];
        
        // Debug: Check if data is received
        error_log("Received data: Name=$name, Number=$number, Route=$route");
        
        //sql query to post the entered information
        $query = "INSERT INTO orrs_train (name, route, current, destination, time, number, fare, passengers, departure_date, arrival_date, arrival_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $mysqli->prepare($query);
        
        if($stmt) {
            //bind parameters
            $rc = $stmt->bind_param('sssssssssss', $name, $route, $current, $destination, $time, $number, $fare, $passengers, $departure_date, $arrival_date, $arrival_time);
            
            if($stmt->execute()) {
                $succ = "Train Added Successfully!";
                error_log("Train added successfully: $name ($number)");
            } else {
                $err = "Failed to add train: " . $stmt->error;
                error_log("Database error: " . $stmt->error);
            }
            $stmt->close();
        } else {
            $err = "Database preparation failed: " . $mysqli->error;
            error_log("Prepare failed: " . $mysqli->error);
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
          <h2 class="page-head-title">Add Train</h2>
          <nav aria-label="breadcrumb" role="navigation">
            <ol class="breadcrumb page-head-nav">
              <li class="breadcrumb-item"><a href="emp-dashboard.php">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="#">Trains</a></li>
              <li class="breadcrumb-item active">Add Train</li>
            </ol>
          </nav>
        </div>
        
        <?php if(isset($succ)) {?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Success!</strong> <?php echo $succ; ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <script>
                setTimeout(function () { 
                    swal("Success!","<?php echo $succ;?>!","success");
                }, 100);
            </script>
        <?php } ?>
        
        <?php if(isset($err)) {?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error!</strong> <?php echo $err; ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <script>
                setTimeout(function () { 
                    swal("Failed!","<?php echo $err;?>!","error");
                }, 100);
            </script>
        <?php } ?>

        <div class="main-content container-fluid">
          <div class="row">
            <div class="col-md-12">
              <div class="card card-border-color card-border-color-success">
                <div class="card-header card-header-divider">Add New Train<span class="card-subtitle"> Please Fill All Details</span></div>
                <div class="card-body">
                  <form method="POST" id="addTrainForm">
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="name">Train Name</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="name" id="name" type="text" placeholder="Enter Train Name" required>
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="number">Train Number</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="number" id="number" type="text" placeholder="Enter Train Number" required>
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="route">Train Route</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="route" id="route" type="text" placeholder="Format: [Source] - [Destination]" required>
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="current">Departure Station</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="current" id="current" type="text" placeholder="Enter Source/Departure" required>
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="destination">Arrival Station</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="destination" id="destination" type="text" placeholder="Enter Destination/Arrival" required>
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="departure_date">Departure Date</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="departure_date" id="departure_date" type="date" required>
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="time">Departure Time</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="time" id="time" type="time" required>
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="arrival_date">Arrival Date</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="arrival_date" id="arrival_date" type="date" required>
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="arrival_time">Arrival Time</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="arrival_time" id="arrival_time" type="time" required>
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="passengers">Number of Passengers</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="passengers" id="passengers" type="number" min="1" placeholder="Enter Total Number of Passengers" required>
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="fare">Train Fare (₹)</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="fare" id="fare" type="number" min="1" step="0.01" placeholder="Enter Fare Amount" required>
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <div class="col-12 col-sm-8 col-lg-6 offset-sm-3">
                        <div class="text-right">
                          <button class="btn btn-space btn-success" name="add_train" type="submit">Add Train</button>
                          <button class="btn btn-space btn-secondary" type="reset">Reset Form</button>
                          <a href="emp-manage-train.php" class="btn btn-space btn-danger">Cancel</a>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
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
    
    <script type="text/javascript">
      $(document).ready(function(){
        // Initialize the javascript
        App.init();
        App.formElements();
        
        // Set minimum date to today
        var today = new Date().toISOString().split('T')[0];
        $('#departure_date').attr('min', today);
        $('#arrival_date').attr('min', today);
        
        // Validate that arrival date is not before departure date
        $('#departure_date, #arrival_date').change(function() {
          var departureDate = new Date($('#departure_date').val());
          var arrivalDate = new Date($('#arrival_date').val());
          
          if (arrivalDate < departureDate) {
            alert('Arrival date cannot be before departure date!');
            $('#arrival_date').val($('#departure_date').val());
          }
        });
        
        // Form submission validation
        $('#addTrainForm').submit(function(e) {
          var departureDate = new Date($('#departure_date').val());
          var arrivalDate = new Date($('#arrival_date').val());
          
          if (arrivalDate < departureDate) {
            e.preventDefault();
            alert('Error: Arrival date cannot be before departure date!');
            return false;
          }
          
          // Check if all required fields are filled
          var requiredFields = $('#addTrainForm').find('[required]');
          var allFilled = true;
          
          requiredFields.each(function() {
            if ($(this).val() === '') {
              allFilled = false;
              $(this).addClass('is-invalid');
            } else {
              $(this).removeClass('is-invalid');
            }
          });
          
          if (!allFilled) {
            e.preventDefault();
            alert('Please fill all required fields!');
            return false;
          }
        });
      });
    </script>
  </body>
</html>