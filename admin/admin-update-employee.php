<!--Server side code to handle passenger sign up-->
 <?php
	session_start();
	include('assets/inc/config.php');
		if(isset($_POST['update_profile']))
		{
            $emp_id = $_GET['emp_id'];
            $emp_fname=$_POST['emp_fname'];
            #$mname=$_POST['mname'];
            $emp_lname=$_POST['emp_lname'];
            $emp_nat_idno=$_POST['emp_nat_idno'];
            $emp_phone=$_POST['emp_phone'];
            $emp_addr = $_POST['emp_addr'];
            $emp_uname=$_POST['emp_uname'];
            $emp_email=$_POST['emp_email'];
            $emp_dept=$_POST['emp_dept'];
            $emp_pwd=sha1(md5($_POST['emp_pwd']));
            
            // Validation checks
            $errors = array();
            
            // Check if all required fields are filled
            if(empty($emp_fname) || empty($emp_lname) || empty($emp_nat_idno) || empty($emp_phone) || 
               empty($emp_addr) || empty($emp_uname) || empty($emp_email) || empty($emp_dept)) {
                $errors[] = "All fields are required";
            }
            
            // Validate phone number (10 digits only)
            if(!empty($emp_phone) && (!preg_match('/^[0-9]{10}$/', $emp_phone))) {
                $errors[] = "Phone number must be exactly 10 digits";
            }
            
            // Validate email format
            if(!empty($emp_email) && !filter_var($emp_email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Please enter a valid email address";
            }
            
            // Check if username or email already exists (excluding current user)
            if(empty($errors)) {
                $check_query = "SELECT emp_id FROM orrs_employee WHERE (emp_uname = ? OR emp_email = ?) AND emp_id != ?";
                $check_stmt = $mysqli->prepare($check_query);
                $check_stmt->bind_param('ssi', $emp_uname, $emp_email, $emp_id);
                $check_stmt->execute();
                $check_stmt->store_result();
                
                if($check_stmt->num_rows > 0) {
                    $errors[] = "Username or email already exists";
                }
                $check_stmt->close();
            }
            
            // If no errors, proceed with update
            if(empty($errors)) {
                // If password is provided, update it too
                if(!empty($_POST['emp_pwd'])) {
                    $query="update orrs_employee set emp_fname=?, emp_lname=?, emp_phone=?, emp_addr=?, emp_nat_idno=?, emp_uname=?, emp_email=?, emp_dept=?, emp_pwd=? where emp_id=? ";
                    $stmt = $mysqli->prepare($query);
                    $rc=$stmt->bind_param('sssssssssi',$emp_fname, $emp_lname, $emp_phone, $emp_addr, $emp_nat_idno, $emp_uname, $emp_email, $emp_dept, $emp_pwd, $emp_id);
                } else {
                    $query="update orrs_employee set emp_fname=?, emp_lname=?, emp_phone=?, emp_addr=?, emp_nat_idno=?, emp_uname=?, emp_email=?, emp_dept=? where emp_id=? ";
                    $stmt = $mysqli->prepare($query);
                    $rc=$stmt->bind_param('ssssssssi',$emp_fname, $emp_lname, $emp_phone, $emp_addr, $emp_nat_idno, $emp_uname, $emp_email, $emp_dept, $emp_id);
                }
                
                $stmt->execute();
                
                if($stmt)
                {
                    $success = "Employee Account Updated";
                }
                else {
                    $err = "Please Try Again Or Try Later";
                }
            } else {
                $err = implode("<br>", $errors);
            }
		}
?>
<!--End Server Side-->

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
          <h2 class="page-head-title">Update Employee</h2>
          <nav aria-label="breadcrumb" role="navigation">
            <ol class="breadcrumb page-head-nav">
              <li class="breadcrumb-item"><a href="admin-dashboard.php">Dashboard</a></li>
              <li class="breadcrumb-item"><a href="#">Employee</a></li>
              <li class="breadcrumb-item active">Manage</li>
            </ol>
          </nav>
        </div>
            <?php if(isset($success)) {?>
                                <!--This code for injecting an alert-->
                <script>
                            setTimeout(function () 
                            { 
                                swal("Success!","<?php echo $success;?>!","success");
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
        <!--Employee Instance-->
        <?php
            $aid=$_GET['emp_id'];
            $ret="select * from orrs_employee where emp_id=?";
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
                <div class="card-header card-header-divider">Update Employee Profile<span class="card-subtitle">Fill All Details</span></div>
                <div class="card-body">
                  <form method ="POST" id="updateEmployeeForm" onsubmit="return validateUpdateEmployeeForm()">
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3"> First Name</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="emp_fname" value="<?php echo $row->emp_fname;?>" id="emp_fname" type="text" required>
                        <small class="text-danger" id="fnameError"></small>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3">Last Name</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="emp_lname" value="<?php echo $row->emp_lname;?>" id="emp_lname" type="text" required>
                        <small class="text-danger" id="lnameError"></small>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3">National ID Number</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="emp_nat_idno" value="<?php echo $row->emp_nat_idno;?>" id="emp_nat_idno" type="text" required>
                        <small class="text-danger" id="natIdError"></small>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3">Contact Number</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="emp_phone" value="<?php echo $row->emp_phone;?>" id="emp_phone" type="text" required maxlength="10">
                        <small class="text-danger" id="phoneError"></small>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3">Address</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="emp_addr" value="<?php echo $row->emp_addr;?>" id="emp_addr" type="text" required>
                        <small class="text-danger" id="addrError"></small>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3">Department</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="emp_dept" value="<?php echo $row->emp_dept;?>" id="emp_dept" type="text" required>
                        <small class="text-danger" id="deptError"></small>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3">Email</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="emp_email" value="<?php echo $row->emp_email;?>" id="emp_email" type="email" required>
                        <small class="text-danger" id="emailError"></small>
                      </div>
                    </div>
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3">Username</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="emp_uname" value="<?php echo $row->emp_uname;?>" id="emp_uname" type="text" required>
                        <small class="text-danger" id="unameError"></small>
                      </div>
                    </div>
                    
                    <div class="form-group row">
                      <label class="col-12 col-sm-3 col-form-label text-sm-right" for="inputText3">Password (Leave blank to keep current)</label>
                      <div class="col-12 col-sm-8 col-lg-6">
                        <input class="form-control" name="emp_pwd" id="emp_pwd" type="password">
                        <small class="text-danger" id="pwdError"></small>
                      </div>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-right">
                          <input class="btn btn-space btn-success" value ="Update Employee " name = "update_profile" type="submit">
                          <button class="btn btn-space btn-danger" type="button" onclick="window.history.back()">Cancel</button>
                        </p>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
        <!--End Employee Instance-->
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
    <script src="assets/js/swal.js" type="text/javascript"></script>

    <script type="text/javascript">
      $(document).ready(function(){
      	//-initialize the javascript
      	App.init();
      	App.formElements();
      });
      
      function validateUpdateEmployeeForm() {
        let isValid = true;
        
        // Reset error messages
        $('.text-danger').text('');
        
        // Get form values
        const fname = $('#emp_fname').val().trim();
        const lname = $('#emp_lname').val().trim();
        const natId = $('#emp_nat_idno').val().trim();
        const phone = $('#emp_phone').val().trim();
        const addr = $('#emp_addr').val().trim();
        const dept = $('#emp_dept').val().trim();
        const email = $('#emp_email').val().trim();
        const uname = $('#emp_uname').val().trim();
        const pwd = $('#emp_pwd').val();
        
        // Validate required fields
        if (!fname) {
          $('#fnameError').text('First name is required');
          isValid = false;
        }
        
        if (!lname) {
          $('#lnameError').text('Last name is required');
          isValid = false;
        }
        
        if (!natId) {
          $('#natIdError').text('National ID is required');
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
        
        if (!dept) {
          $('#deptError').text('Department is required');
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
        
        // Password validation (only if provided)
        if (pwd && pwd.length < 6) {
          $('#pwdError').text('Password must be at least 6 characters long');
          isValid = false;
        }
        
        return isValid;
      }
      
      // Real-time validation for phone number
      $('#emp_phone').on('input', function() {
        const phone = $(this).val();
        if (!/^[0-9]{0,10}$/.test(phone)) {
          $(this).val(phone.slice(0, -1));
        }
      });
    </script>
  </body>

</html>