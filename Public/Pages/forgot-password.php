<?php require_once __DIR__ . '/../../src/handler/configuration-login.php'; ?>


<!DOCTYPE html>

<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Visual Net | Forgot Password</title>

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
      <p>Enter your email below and we will send you a link to reset your password.</p> 
      <form action="/../handler/forgot-password-handler"  method="post">
        <div class="input-group mb-3">
          <input type="email" class="form-control" placeholder="Email" name="email" id="email" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-8">
          </div>
          <!-- /.col -->
          <div class="col-4">
            <button type="submit" value="login" name="password-reset-token" class="btn btn-primary btn-block">Send</button>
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
<?php if($_SESSION['success'] === "success") {
     echo '<script>
     $(function() {
    var Toast = Swal.mixin({
      toast: true,
      position: "middle",
      showConfirmButton: false,
      showCloseButton: true
    });
     Toast.fire({
        icon: "success",
        title: "Success! Check your Email for the link to reset your password. Please check your spam folder as well."
      })
    });
    </script>';
     $_SESSION['success'] ="";
      } 
     if($_SESSION['email_error'] === "error") {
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
        title: "Email not found. Please try again."
      })
    });
    </script>';
     $_SESSION['email_error'] ="";
      }
     if($_SESSION['pass_update_fail'] === "error") {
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
        title: "An error occured. Please re-enter your email and try again."
      })
    });
    </script>';
     $_SESSION['pass_update_fail'] ="";
      }   ?>
</body>
</html>
