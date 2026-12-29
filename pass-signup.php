<!--Server side code to handle passenger sign up-->
<?php
	session_start();
	include('assets/inc/config.php');
		if(isset($_POST['pass_register']))
		{
			$pass_fname=$_POST['pass_fname'];
			#$mname=$_POST['mname'];
			$pass_lname=$_POST['pass_lname'];
			$pass_phone=$_POST['pass_phone'];
			$pass_addr=$_POST['pass_addr'];
			$pass_uname=$_POST['pass_uname'];
			$pass_email=$_POST['pass_email'];
			$pass_pwd=sha1(md5($_POST['pass_pwd']));
			
			// Validation checks
			$errors = array();
			
			// Check if all fields are filled
			if(empty($pass_fname) || empty($pass_lname) || empty($pass_phone) || empty($pass_addr) || 
			   empty($pass_uname) || empty($pass_email) || empty($_POST['pass_pwd'])) {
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
			
			// Check if username or email already exists
			if(empty($errors)) {
				$check_query = "SELECT pass_id FROM orrs_passenger WHERE pass_uname = ? OR pass_email = ?";
				$check_stmt = $mysqli->prepare($check_query);
				$check_stmt->bind_param('ss', $pass_uname, $pass_email);
				$check_stmt->execute();
				$check_stmt->store_result();
				
				if($check_stmt->num_rows > 0) {
					$errors[] = "Username or email already exists";
				}
				$check_stmt->close();
			}
			
			// If no errors, proceed with registration
			if(empty($errors)) {
				//sql to insert captured values
				$query="insert into orrs_passenger (pass_fname, pass_lname, pass_phone, pass_addr, pass_uname, pass_email, pass_pwd) values(?,?,?,?,?,?,?)";
				$stmt = $mysqli->prepare($query);
				$rc=$stmt->bind_param('sssssss',$pass_fname, $pass_lname, $pass_phone, $pass_addr, $pass_uname, $pass_email, $pass_pwd);
				$stmt->execute();
				
				if($stmt)
				{
					$success = "Created Account Proceed To Log In";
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
  
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="shortcut icon" href="assets/img/favicon.ico">
    <title>Online Railway Reservation System</title>
    <link rel="stylesheet" type="text/css" href="assets/lib/perfect-scrollbar/css/perfect-scrollbar.css"/>
    <link rel="stylesheet" type="text/css" href="assets/lib/material-design-icons/css/material-design-iconic-font.min.css"/>
    <link rel="stylesheet" href="assets/css/app.css" type="text/css"/>
  </head>
  <body class="be-splash-screen">
    <div class="be-wrapper be-login">
      <div class="be-content">
        <div class="main-content container-fluid">
          <div class="splash-container">
            <div class="card card-border-color card-border-color-success">
              <div class="card-header"><img class="logo-img" src="assets/img/logo-xx.png" alt="logo" width="{conf.logoWidth}" height="27"><span class="splash-description">Passenger Registration Form</span></div>
              <div class="card-body">
            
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

              <!--Login Form-->
                <form method ="POST" id="registrationForm" onsubmit="return validateForm()">
                  <div class="login-form">

                    <div class="form-group">
                      <div class="row align-items-center">
                        <div class="col-4">
                          <label for="pass_fname" class="col-form-label">First Name:</label>
                        </div>
                        <div class="col-8">
                          <input class="form-control" name="pass_fname" id="pass_fname" type="text" placeholder="Enter Your First Name" autocomplete="off" required>
                          <small class="text-danger" id="fnameError"></small>
                        </div>
                      </div>
                    </div>

                    <div class="form-group">
                      <div class="row align-items-center">
                        <div class="col-4">
                          <label for="pass_lname" class="col-form-label">Last Name:</label>
                        </div>
                        <div class="col-8">
                          <input class="form-control" name="pass_lname" id="pass_lname" type="text" placeholder="Enter Your Last Name" autocomplete="off" required>
                          <small class="text-danger" id="lnameError"></small>
                        </div>
                      </div>
                    </div>

                    <div class="form-group">
                      <div class="row align-items-center">
                        <div class="col-4">
                          <label for="pass_phone" class="col-form-label">Phone:</label>
                        </div>
                        <div class="col-8">
                          <input class="form-control" name="pass_phone" id="pass_phone" type="text" placeholder="Enter Your Phone Number (10 digits)" autocomplete="off" required maxlength="10">
                          <small class="text-danger" id="phoneError"></small>
                        </div>
                      </div>
                    </div>

                    <div class="form-group">
                      <div class="row align-items-center">
                        <div class="col-4">
                          <label for="pass_addr" class="col-form-label">Address:</label>
                        </div>
                        <div class="col-8">
                          <input class="form-control" name="pass_addr" id="pass_addr" type="text" placeholder="Enter Your Address" autocomplete="off" required>
                          <small class="text-danger" id="addrError"></small>
                        </div>
                      </div>
                    </div>

                    <div class="form-group">
                      <div class="row align-items-center">
                        <div class="col-4">
                          <label for="pass_uname" class="col-form-label">Username:</label>
                        </div>
                        <div class="col-8">
                          <input class="form-control" name="pass_uname" id="pass_uname" type="text" placeholder="Enter Your Username" autocomplete="off" required>
                          <small class="text-danger" id="unameError"></small>
                        </div>
                      </div>
                    </div>

                    <div class="form-group">
                      <div class="row align-items-center">
                        <div class="col-4">
                          <label for="pass_email" class="col-form-label">Email:</label>
                        </div>
                        <div class="col-8">
                          <input class="form-control" name="pass_email" id="pass_email" type="email" placeholder="Enter Your Email Address" autocomplete="off" required>
                          <small class="text-danger" id="emailError"></small>
                        </div>
                      </div>
                    </div>

                    <div class="form-group">
                      <div class="row align-items-center">
                        <div class="col-4">
                          <label for="pass_pwd" class="col-form-label">Password:</label>
                        </div>
                        <div class="col-8">
                          <input class="form-control" name="pass_pwd" id="pass_pwd" type="password" placeholder="Password" required>
                          <small class="text-danger" id="pwdError"></small>
                        </div>
                      </div>
                    </div>

                    <div class="form-group row login-submit">
                      <div class="col-6"><a class="btn btn-outline-success btn-xl" href="pass-login.php">Login</a></div>
                      <div class="col-6"><input type = "submit" name ="pass_register" class="btn btn-outline-danger btn-xl" value ="Register"></div>
                    </div>

                  </div>
                </form>
                <!--End Login-->
              </div>
            </div>
            <div class="splash-footer">&copy; 2019 - <?php echo date ('Y');?> Online Railway Reservation System | Developed By Martin Mbithi Nzilani</div>

          </div>
        </div>
      </div>
    </div>
    <script src="assets/lib/jquery/jquery.min.js" type="text/javascript"></script>
    <script src="assets/lib/perfect-scrollbar/js/perfect-scrollbar.min.js" type="text/javascript"></script>
    <script src="assets/lib/bootstrap/dist/js/bootstrap.bundle.min.js" type="text/javascript"></script>
    <script src="assets/js/app.js" type="text/javascript"></script>
    <script src="assets/js/swal.js"></script>
    <script type="text/javascript">
      $(document).ready(function(){
      	//-initialize the javascript
      	App.init();
      });
      
      function validateForm() {
        let isValid = true;
        
        // Reset error messages
        $('.text-danger').text('');
        
        // Get form values
        const fname = $('#pass_fname').val().trim();
        const lname = $('#pass_lname').val().trim();
        const phone = $('#pass_phone').val().trim();
        const addr = $('#pass_addr').val().trim();
        const uname = $('#pass_uname').val().trim();
        const email = $('#pass_email').val().trim();
        const pwd = $('#pass_pwd').val();
        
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
        
        if (!uname) {
          $('#unameError').text('Username is required');
          isValid = false;
        }
        
        if (!email) {
          $('#emailError').text('Email is required');
          isValid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
          $('#emailError').text('Please enter a valid email address');
          isValid = false;
        }
        
        if (!pwd) {
          $('#pwdError').text('Password is required');
          isValid = false;
        } else if (pwd.length < 6) {
          $('#pwdError').text('Password must be at least 6 characters long');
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