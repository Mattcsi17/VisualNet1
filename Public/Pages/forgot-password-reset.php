<?php require_once __DIR__ . '/../../src/handler/configuration-login.php'; 
      require_once __DIR__ . '/../../src/handler/forgot-password-validate.php';?>


<!DOCTYPE html>

<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Visual Net | Reset Password</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="/../plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="/../plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="/../dist/css/adminlte.min.css">
    <!-- sweetalert -->
  <link rel="stylesheet" href="/../plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <!-- /.login-logo -->
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <strong><b class="h1">Visual Net</b></strong><img style="padding-left: 10px" src="/../images/csi54x70.gif" />
    </div>
    <div class="card-body login-card-body">
      <div class="login-box-msg">
      <p>Enter your new password and confirm it below.</p> 
      <form action="/../handler/forgot-password-update-handler"  method="post">
        <input type="hidden" name="email" value="<?php echo $email;?>">
        <input type="hidden" name="reset_link_token" value="<?php echo $token;?>">
        <input type="hidden" name="destination" value="<?php echo $_SERVER["REQUEST_URI"]; ?>"/>
        <div class="input-group mb-3">
          <input type="password" class="form-control" id="newpassword" name="newpassword" placeholder="new password" onkeyup='check();' >
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
         <div class="input-group mb-3">
         <input type="password" class="form-control" id="confirmpassword" name="confirmpassword" placeholder="confrim password" onkeyup='check();' >
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="col-5">
        <span id="message"></span>
        </div>
        <div class="row">
          <div class="col-8">
          </div>
          <!-- /.col -->
          <div class="col-4">
            <button type="submit" value="login" class="btn btn-primary btn-block">Reset</button>
          </div>
          <!-- /.col -->
        </div>
      </form>
    </div>
    <!-- /.login-card-body -->
  </div>
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="/../plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="/../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="/../dist/js/adminlte.min.js"></script>
<script src="/../plugins/sweetalert2/sweetalert2.min.js"></script>
<script src="/../plugins/toastr/toastr.min.js"></script>
<script>
      var check = function() {
      if (document.getElementById('newpassword').value ==
          document.getElementById('confirmpassword').value) {
          document.getElementById('message').style.color = 'green';
          document.getElementById('message').innerHTML = 'matching';
      } else {
          document.getElementById('message').style.color = 'red';
          document.getElementById('message').innerHTML = 'not matching';
      }
  }
    </script>
<?php
     if($_SESSION['form_error'] === "error") {
     echo '<script>
     $(function() {
    var Toast = Swal.mixin({
      toast: true,
      position: "middle",
      showConfirmButton: false,
      showCloseButton: true
    });
     Toast.fire({
        icon: "warning",
        title: "Please fill out all fields and try again."
      })
    });
    </script>';
     $_SESSION['form_error'] ="";
      }
     if($_SESSION['pass_len_error'] === "error") {
     echo '<script>
     $(function() {
    var Toast = Swal.mixin({
      toast: true,
      position: "middle",
      showConfirmButton: false,
      showCloseButton: true
    });
     Toast.fire({
        icon: "warning",
        title: "Password can only be up to 10 characters long."
      })
    });
    </script>';
     $_SESSION['pass_len_error'] ="";
      }
      if($_SESSION['pass_match_error'] === "error") {
     echo '<script>
     $(function() {
    var Toast = Swal.mixin({
      toast: true,
      position: "middle",
      showConfirmButton: false,
      showCloseButton: true
    });
     Toast.fire({
        icon: "warning",
        title: "Password and Confirm Password must be the same."
      })
    });
    </script>';
     $_SESSION['pass_match_error'] ="";
      }    ?>
</body>
</html>
