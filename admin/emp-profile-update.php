<?php
    session_start();
    include('assets/inc/config.php');
    //date_default_timezone_set('Africa /Nairobi');
    include('assets/inc/checklogin.php');
    check_login();
    $aid=$_SESSION['admin_id'];
    if(isset($_POST['Update_Profile']))
    {
        $admin_fname=$_POST['admin_fname'];
        $admin_lname = $_POST['admin_lname'];
        $admin_email=$_POST['admin_email'];
        $admin_uname=$_POST['admin_uname'];
        
        // Validation checks
        $errors = array();
        
        // Check if all required fields are filled
        if(empty($admin_fname) || empty($admin_lname) || empty($admin_email) || empty($admin_uname)) {
            $errors[] = "All fields are required";
        }
        
        // Validate email format
        if(!empty($admin_email) && !filter_var($admin_email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email address";
        }
        
        // Check if username or email already exists (excluding current user)
        if(empty($errors)) {
            $check_query = "SELECT admin_id FROM orrs_admin WHERE (admin_uname = ? OR admin_email = ?) AND admin_id != ?";
            $check_stmt = $mysqli->prepare($check_query);
            $check_stmt->bind_param('ssi', $admin_uname, $admin_email, $aid);
            $check_stmt->execute();
            $check_stmt->store_result();
            
            if($check_stmt->num_rows > 0) {
                $errors[] = "Username or email already exists";
            }
            $check_stmt->close();
        }
        
        // If no errors, proceed with update
        if(empty($errors)) {
            $query="update  orrs_admin set admin_fname = ?, admin_lname = ?,  admin_email = ?, admin_uname = ? where admin_id=?";
            $stmt = $mysqli->prepare($query);
            $rc=$stmt->bind_param('ssssi', $admin_fname, $admin_lname,  $admin_email, $admin_uname, $aid);
            $stmt->execute();
            
            if($stmt)
            {
                $succ = "Your Profile Has Been Updated";
            }
            else 
            {
                $err = "Please Try Again Later";
            }
        } else {
            $err = implode("<br>", $errors);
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
          <h2 class="page-head-title">Profile </h2>
          <nav aria-label="breadcrumb" role="navigation">
            <ol class="breadcrumb page-head-nav">
              <li class="breadcrumb-item"><a href="admin-dashboard.php">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="#">Profile</a></li>
              <li class="breadcrumb-item active">Update Profile</li>
            </ol>
          </nav>
        </div>
            <?php if(isset($succ)) {?>
                                <!--This code for injecting an alert-->
                <script>
                            setTimeout(function () 
                            { 
                                swal("Success!","<?php echo $succ;?>!","success");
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
            $aid=$_SESSION['admin_id'];
            $ret="select * from orrs_admin where admin_id=?";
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
                <div class="card-header card-header-divider">Update Your Profile<span class="card-subtitle">Fill All Details</span></div>
                <div class="card-body">
                  <form method ="POST" id="adminProfileForm" onsubmit="return validateAdminProfileForm()">
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3">First Name</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="admin_fname" value="<?php echo $row->admin_fname;?>" id="admin_fname" type="text" required>
                        <small class="text-danger" id="fnameError"></small>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3">Last Name</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="admin_lname" value="<?php echo $row->admin_lname;?>" id="admin_lname" type="text" required>
                        <small class="text-danger" id="lnameError"></small>
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3">Email</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="admin_email" value="<?php echo $row->admin_email;?>" id="admin_email" type="text" required>
                        <small class="text-danger" id="emailError"></small>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3">Username</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="admin_uname" value="<?php echo $row->admin_uname;?>" id="admin_uname" type="text" required>
                        <small class="text-danger" id="unameError"></small>
                      </div>
                    </div>
                    
                    <div class="col-sm-6">
                        <p class="text-right">
                          <input class="btn btn-space btn-success" value ="Update Profile" name = "Update_Profile" type="submit">
                          <button class="btn btn-space btn-danger" type="button" onclick="window.history.back()">Cancel</button>
                        </p>
                      </div>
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
      });
      
      function validateAdminProfileForm() {
        let isValid = true;
        
        // Reset error messages
        $('.text-danger').text('');
        
        // Get form values
        const fname = $('#admin_fname').val().trim();
        const lname = $('#admin_lname').val().trim();
        const email = $('#admin_email').val().trim();
        const uname = $('#admin_uname').val().trim();
        
        // Validate required fields
        if (!fname) {
          $('#fnameError').text('First name is required');
          isValid = false;
        }
        
        if (!lname) {
          $('#lnameError').text('Last name is required');
          isValid = false;
        }
        
        if (!email) {
          $('#emailError').text('Email is required');
          isValid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
          $('#emailError').text('Please enter a valid email address');
          isValid = false;
        }
        
        if (!uname) {
          $('#unameError').text('Username is required');
          isValid = false;
        }
        
        return isValid;
      }
    </script>
  </body>

</html>