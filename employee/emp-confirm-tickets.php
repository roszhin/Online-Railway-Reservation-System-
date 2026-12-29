<?php
    session_start();
    include('assets/inc/config.php');
    include('assets/inc/checklogin.php');
    check_login();
    $aid=$_SESSION['emp_id'];
    if(isset($_POST['train_fare_confirm_checkout']))
    {
        $id = $_GET['ticket_id'];
        $confirmation = $_POST['confirmation'];
        
        //sql file to update the table of passengers with the new captured information
        $query = "UPDATE orrs_train_tickets SET confirmation = ? WHERE ticket_id = ?";
        $stmt = $mysqli->prepare($query);
        $rc = $stmt->bind_param('si', $confirmation, $id);
        $stmt->execute();
        
        if($stmt)
        {
            $succ = "Ticket Payment Confirmed";
        }
        else 
        {
            $err = "Please Try Again Later";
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
          <h2 class="page-head-title">Train Ticket Checkout Approval</h2>
          <nav aria-label="breadcrumb" role="navigation">
            <ol class="breadcrumb page-head-nav">
              <li class="breadcrumb-item"><a href="emp-dashboard.php">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="#">Tickets</a></li>
              <li class="breadcrumb-item"><a href="#">Manage</a></li>
            </ol>
          </nav>
        </div>
        
        <?php if(isset($succ)) {?>
            <script>
                setTimeout(function () { 
                    swal("Success!","<?php echo $succ;?>!","success");
                }, 100);
            </script>
        <?php } ?>
        
        <?php if(isset($err)) {?>
            <script>
                setTimeout(function () { 
                    swal("Failed!","<?php echo $err;?>!","Failed");
                }, 100);
            </script>
        <?php } ?>
        
        <div class="main-content container-fluid">
        <?php
            $aid = $_GET['ticket_id'];
            $ret = "SELECT tt.*, t.departure_date, t.time as departure_time, t.arrival_date, t.arrival_time 
                    FROM orrs_train_tickets tt 
                    JOIN orrs_train t ON tt.train_no = t.number 
                    WHERE tt.ticket_id = ?";
            $stmt = $mysqli->prepare($ret);
            $stmt->bind_param('i', $aid);
            $stmt->execute();
            $res = $stmt->get_result();
            
            while($row = $res->fetch_object())
            {
        ?>
          <div class="row">
            <div class="col-md-12">
              <div class="card card-border-color card-border-color-success">
                <div class="card-header card-header-divider">Ticket Details</div>
                <div class="card-body">
                  <form method="POST">
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right">Passenger Name</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly value="<?php echo $row->pass_name;?>" type="text">
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right">Email</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly value="<?php echo $row->pass_email;?>" type="text">
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right">Address</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly value="<?php echo $row->pass_addr;?>" type="text">
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right">Train Number</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly value="<?php echo $row->train_no;?>" type="text">
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right">Train Name</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly value="<?php echo $row->train_name;?>" type="text">
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right">Departure Station</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly value="<?php echo $row->train_dep_stat;?>" type="text">
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right">Arrival Station</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly value="<?php echo $row->train_arr_stat;?>" type="text">
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right">Departure Date</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly value="<?php echo date('d-m-Y', strtotime($row->departure_date));?>" type="text">
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right">Departure Time</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly value="<?php echo $row->departure_time;?>" type="text">
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right">Arrival Date</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly value="<?php echo date('d-m-Y', strtotime($row->arrival_date));?>" type="text">
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right">Arrival Time</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly value="<?php echo $row->arrival_time;?>" type="text">
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right">Train Fare</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly value="₹<?php echo $row->train_fare;?>" type="text">
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right">Payment Code</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" readonly value="<?php echo $row->fare_payment_code;?>" type="text">
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right">Confirmation</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <select class="form-control" name="confirmation" required>
                          <option value="">--Select--</option>
                          <option value="Approved" <?php echo $row->confirmation == 'Approved' ? 'selected' : ''; ?>>Approved</option>
                          <option value="Pending" <?php echo $row->confirmation == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                        </select>
                      </div>
                    </div>

                    <div class="form-group row">
                      <div class="col-12 col-sm-8 col-lg-6 offset-sm-3">
                        <div class="text-right">
                          <input class="btn btn-space btn-success" value="Confirm Payment" name="train_fare_confirm_checkout" type="submit">
                          <a href="emp-tickets.php" class="btn btn-space btn-danger">Cancel</a>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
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
    <script type="text/javascript">
      $(document).ready(function(){
      	//-initialize the javascript
      	App.init();
      	App.formElements();
      });
    </script>
  </body>
</html>