<!--Start Server side code to give us and hold session-->
<?php
  session_start();
  include('assets/inc/config.php');
  include('assets/inc/checklogin.php');
  check_login();
  $aid=$_SESSION['pass_id'];

  // Get current date and time for filtering
  $current_date = date('Y-m-d');
  $current_time = date('H:i'); // Remove seconds from time format

  // Initialize search variables
  $search_date = $current_date;
  $search_time = $current_time;
  $where_conditions = array();
  $query_params = array();
  $param_types = '';

  // Check if search form is submitted
  if(isset($_POST['search_train'])) {
    $search_date = $_POST['search_date'];
    $search_time = $_POST['search_time'];
    
    // Only show trains with departure date >= selected date
    $where_conditions[] = "departure_date >= ?";
    $query_params[] = $search_date;
    $param_types .= 's';
    
    // If selected date is today, also filter by time
    if($search_date == $current_date) {
      $where_conditions[] = "time >= ?";
      $query_params[] = $search_time;
      $param_types .= 's';
    }
  } else {
    // Default: show only future trains
    $where_conditions[] = "(departure_date > ? OR (departure_date = ? AND time >= ?))";
    $query_params[] = $current_date;
    $query_params[] = $current_date;
    $query_params[] = $current_time;
    $param_types .= 'sss';
  }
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
          <h2 class="page-head-title">Book Train</h2>
          <nav aria-label="breadcrumb" role="navigation">
            <ol class="breadcrumb page-head-nav">
              <li class="breadcrumb-item"><a href="pass">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="#">Book Train</a></li>
              <li class="breadcrumb-item active">Reserve Train</li>
            </ol>
          </nav>
        </div>

        <div class="main-content container-fluid">
          <!-- Search Form -->
          <div class="row">
            <div class="col-md-12">
              <div class="card card-border-color card-border-color-primary">
                <div class="card-header card-header-divider">Search Trains</div>
                <div class="card-body">
                  <form method="POST" class="form-horizontal">
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="search_date">Departure Date</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="search_date" id="search_date" type="date" value="<?php echo $search_date; ?>" min="<?php echo $current_date; ?>" required>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="search_time">Departure Time (From)</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="search_time" id="search_time" type="time" value="<?php echo $search_time; ?>" step="60" required>
                        <small class="form-text text-muted">Select time in HH:MM format (24-hour)</small>
                      </div>
                    </div>
                    <div class="form-group row">
                      <div class="col-12 col-sm-8 col-lg-6 offset-sm-3">
                        <button type="submit" name="search_train" class="btn btn-space btn-primary">Search Trains</button>
                        <a href="pass-book-train.php" class="btn btn-space btn-secondary">Reset</a>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-sm-12">
              <div class="card card-table">
                <div class="card-header">
                  Available Trains
                  <?php if(isset($_POST['search_train'])): ?>
                    <span class="badge badge-info">Filtered by: <?php echo date('d-m-Y', strtotime($search_date)); ?> from <?php echo date('h:i A', strtotime($search_time)); ?></span>
                  <?php else: ?>
                    <span class="badge badge-info">Showing upcoming trains</span>
                  <?php endif; ?>
                </div>
                <div class="card-body">
                  <table class="table table-striped table-bordered table-hover table-fw-widget" id="table1">
                    <thead class="thead-dark">
                      <tr>
                        <th>Train Number</th>
                        <th>Train</th>
                        <th>Route</th>
                        <th>Departure</th>
                        <th>Arrival</th>
                        <th>Dep.Time</th>
                        <th>Dep.Date</th>
                        <th>Arr.Date</th>
                        <th>Arr.Time</th>
                        <th>Fare</th>
                        <th>Available Seats</th>
                        <th>Action</th>
                      </tr>
                    </thead>
                    <tbody>
                    <?php
                        /*
                        *Lets get details of available trains with filters!!
                        */
                        $ret = "SELECT * FROM orrs_train";
                        
                        // Add WHERE conditions if any
                        if (!empty($where_conditions)) {
                          $ret .= " WHERE " . implode(" AND ", $where_conditions);
                        }
                        
                        $ret .= " ORDER BY departure_date, time";
                        
                        $stmt = $mysqli->prepare($ret);
                        
                        // Bind parameters if any
                        if (!empty($query_params)) {
                          $stmt->bind_param($param_types, ...$query_params);
                        }
                        
                        $stmt->execute();
                        $res = $stmt->get_result();
                        $cnt = 1;
                        
                        if($res->num_rows > 0) {
                          while($row = $res->fetch_object()) {
                    ?>
                      <tr class="odd gradeX even gradeC odd gradeA even gradeA ">
                        <td><?php echo $row->number;?></td>
                        <td><?php echo $row->name;?></td>
                        <td><?php echo $row->route;?></td>
                        <td class="center"><?php echo $row->current;?></td>
                        <td class="center"><?php echo $row->destination;?></td>
                        <td class="center"><?php echo $row->time;?></td>
                        <td class="center"><?php echo date('d-m-Y', strtotime($row->departure_date));?></td>
                        <td class="center"><?php echo date('d-m-Y', strtotime($row->arrival_date));?></td>
                        <td class="center"><?php echo date('h:i A', strtotime($row->arrival_time));?></td>
                        <td class="center">₹<?php echo $row->fare;?> <small class="text-muted">per seat</small></td>
                        <td class="center">
                          <?php 
                          $seat_class = '';
                          if($row->passengers == 0) {
                              $seat_class = 'text-danger font-weight-bold';
                          } elseif($row->passengers <= 10) {
                              $seat_class = 'text-warning font-weight-bold';
                          }
                          ?>
                          <span class="<?php echo $seat_class; ?>"><?php echo $row->passengers; ?></span>
                        </td>
                        <td class="center">
                          <?php if($row->passengers > 0): ?>
                            <a href="pass-book-specific-train.php?id=<?php echo $row->id?>"><button class="btn btn-success btn-sm">Book</button></a>
                          <?php else: ?>
                            <button class="btn btn-secondary btn-sm" disabled>Sold Out</button>
                          <?php endif; ?>
                        </td>
                      </tr>
                    <?php 
                          }
                        } else {
                    ?>
                      <tr>
                        <td colspan="12" class="text-center">No trains found for the selected criteria.</td>
                      </tr>
                    <?php } ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
         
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
        
        // Set minimum date to today
        var today = new Date().toISOString().split('T')[0];
        document.getElementById('search_date').setAttribute('min', today);
        
        // Update time validation based on selected date
        $('#search_date').change(function() {
          var selectedDate = $(this).val();
          var today = new Date().toISOString().split('T')[0];
          
          if (selectedDate === today) {
            // If selected date is today, set current time as minimum (in HH:MM format)
            var now = new Date();
            var currentTime = now.getHours().toString().padStart(2, '0') + ':' + 
                            now.getMinutes().toString().padStart(2, '0');
            $('#search_time').val(currentTime);
            $('#search_time').attr('min', currentTime);
          } else {
            // If future date, remove time restriction and set to 00:00
            $('#search_time').val('00:00');
            $('#search_time').removeAttr('min');
          }
        });
        
        // Initialize time restriction on page load
        var selectedDate = $('#search_date').val();
        var today = new Date().toISOString().split('T')[0];
        if (selectedDate === today) {
          var now = new Date();
          var currentTime = now.getHours().toString().padStart(2, '0') + ':' + 
                          now.getMinutes().toString().padStart(2, '0');
          $('#search_time').val(currentTime);
          $('#search_time').attr('min', currentTime);
        } else {
          $('#search_time').val('00:00');
        }
      });
    </script>
  </body>

</html>