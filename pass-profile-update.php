<?php
    session_start();
    include('assets/inc/config.php');
    //date_default_timezone_set('Africa /Nairobi');
    include('assets/inc/checklogin.php');
    check_login();
    $aid=$_SESSION['pass_id'];
    if(isset($_POST['Update_Profile']))
    {
        $pass_fname=$_POST['pass_fname'];
        $pass_lname = $_POST['pass_lname'];
        $pass_phone=$_POST['pass_phone'];
        $pass_addr=$_POST['pass_addr'];
        $pass_email=$_POST['pass_email'];
        $pass_uname=$_POST['pass_uname'];
        $pass_bday=$_POST['pass_bday'];
        //$pass_ocupation=$_POST['pass_occupation'];
        $pass_bio=($_POST['pass_bio']);
        
        // Validation checks
        $errors = array();
        
        // Check if all required fields are filled
        if(empty($pass_fname) || empty($pass_lname) || empty($pass_phone) || empty($pass_addr) || 
           empty($pass_email) || empty($pass_uname) || empty($pass_bday)) {
            $errors[] = "All fields are required";
        }
        
        // Validate phone number (10 digits only)
        if(!empty($pass_phone) && (!preg_match('/^[0-9]{10}$/', $pass_phone))) {
            $errors[] = "Phone number must be exactly 10 digits";
        }
        
        // Validate email format
        if(!empty($pass_email) && !filter_var($pass_email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email address";
        }
        
        // Check if username or email already exists (excluding current user)
        if(empty($errors)) {
            $check_query = "SELECT pass_id FROM orrs_passenger WHERE (pass_uname = ? OR pass_email = ?) AND pass_id != ?";
            $check_stmt = $mysqli->prepare($check_query);
            $check_stmt->bind_param('ssi', $pass_uname, $pass_email, $aid);
            $check_stmt->execute();
            $check_stmt->store_result();
            
            if($check_stmt->num_rows > 0) {
                $errors[] = "Username or email already exists";
            }
            $check_stmt->close();
        }
        
        // If no errors, proceed with update
        if(empty($errors)) {
            $query="update  orrs_passenger set pass_fname = ?, pass_lname = ?, pass_phone = ?, pass_addr = ?, pass_email = ?, pass_uname = ?, pass_bday = ?, pass_bio = ? where pass_id=?";
            $stmt = $mysqli->prepare($query);
            $rc=$stmt->bind_param('ssssssssi', $pass_fname, $pass_lname, $pass_phone, $pass_addr, $pass_email, $pass_uname, $pass_bday, $pass_bio, $aid);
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
              <li class="breadcrumb-item"><a href="pass-dashboard.php">Dashboard</a></li>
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
                <div class="card-header card-header-divider">Update Your Profile<span class="card-subtitle">Fill All Details</span></div>
                <div class="card-body">
                  <form method ="POST" id="profileForm" onsubmit="return validateProfileForm()">
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3">First Name</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="pass_fname" value="<?php echo $row->pass_fname;?>" id="pass_fname" type="text" required>
                        <small class="text-danger" id="fnameError"></small>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3"> Last Name</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="pass_lname" value="<?php echo $row->pass_lname;?>" id="pass_lname" type="text" required>
                        <small class="text-danger" id="lnameError"></small>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3"> Phone Number</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="pass_phone" value="<?php echo $row->pass_phone;?>" id="pass_phone" type="text" required maxlength="10">
                        <small class="text-danger" id="phoneError"></small>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3"> Address</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="pass_addr" value="<?php echo $row->pass_addr;?>" id="pass_addr" type="text" required>
                        <small class="text-danger" id="addrError"></small>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3"> Email</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="pass_email" value="<?php echo $row->pass_email;?>" id="pass_email" type="text" required>
                        <small class="text-danger" id="emailError"></small>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3"> Username</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="pass_uname" value="<?php echo $row->pass_uname;?>" id="pass_uname" type="text" required>
                        <small class="text-danger" id="unameError"></small>
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3"> Birthday</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="pass_bday" value="<?php echo $row->pass_bday;?>" id="pass_bday" type="text" required>
                        <small class="text-danger" id="bdayError"></small>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3"> Bio</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <textarea class="form-control" name="pass_bio"  id="pass_bio" type="text"><?php echo $row->pass_bio;?></textarea>
                      </div>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-right">
                          <input class="btn btn-space btn-success" value ="Update Profile" name = "Update_Profile" type="submit">
                          <button class="btn btn-space btn-secondary" type="button" onclick="window.history.back()">Cancel</button>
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
      
      function validateProfileForm() {
        let isValid = true;
        
        // Reset error messages
        $('.text-danger').text('');
        
        // Get form values
        const fname = $('#pass_fname').val().trim();
        const lname = $('#pass_lname').val().trim();
        const phone = $('#pass_phone').val().trim();
        const addr = $('#pass_addr').val().trim();
        const email = $('#pass_email').val().trim();
        const uname = $('#pass_uname').val().trim();
        const bday = $('#pass_bday').val().trim();
        
        // Validate required fields
        if (!fname) {
          $('#fnameError').text('First name is required');
          isValid = false;
        }
        
        if (!lname) {
          $('#lnameError').text('Last name is required');
          isValid = false;
        }
        
        if (!phone) {
          $('#phoneError').text('Phone number is required');
          isValid = false;
        } else if (!/^[0-9]{10}$/.test(phone)) {
          $('#phoneError').text('Phone number must be exactly 10 digits');
          isValid = false;
        }
        
        if (!addr) {
          $('#addrError').text('Address is required');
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
        
        if (!bday) {
          $('#bdayError').text('Birthday is required');
          isValid = false;
        }
        
        return isValid;
      }
      
      // Real-time validation for phone number
      $('#pass_phone').on('input', function() {
        const phone = $(this).val();
        if (!/^[0-9]{0,10}$/.test(phone)) {
          $(this).val(phone.slice(0, -1));
        }
      });
    </script>
  </body>
</html>