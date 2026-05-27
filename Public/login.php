<?php require_once __DIR__ . '/../src/handler/configuration-login.php'; ?>


<!DOCTYPE html>

<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Visual Net | Log in</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/adminlte.min.css">
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <!-- /.login-logo -->
  <div class="card card-outline card-primary">
    <div class="card-header text-center">
      <strong><b class="h1">Visual Net</b></strong><img style="padding-left: 10px" src="images/csi54x70.gif" />
    </div>
    <div class="card-body login-card-body">
      <div class="login-box-msg"> <?php if ($_SESSION['form_error'] === "error") {
                                        echo '<p style="color:red">Wrong username or password.</p>';
                                        $_SESSION['form_error'] = "";
                                          }
                                        elseif ($_SESSION['password_len_error'] === "error") {
                                        echo '<p style="color:red">Wrong username or password.</p>';
                                        $_SESSION['password_len_error'] = "";
                                          }
                                        elseif ($_SESSION['sql_con_error'] === "error") {
                                        echo '<p style="color:red">An unexpected error occurred. Please contact your account administrator.</p>';
                                        $_SESSION['sql_con_error'] = "";
                                          }  
                                        elseif ($_SESSION['deactive'] === "error") {
                                        echo '<p style="color:red"> Your account is not active. </p>';
                                        $_SESSION['deactive'] = "";
                                          }
                                        elseif ($_SESSION['pass_update_success'] === "success") {
                                        echo '<p style="color:green"> Your password has been updated. Please login below. </p>';
                                        $_SESSION['pass_update_success'] = "";
                                          }
                                        elseif ($_SESSION['pass_update_fail'] === "error") {
                                        echo '<p style="color:red"> An error occured. Please re-enter your email and try again. </p>';
                                        $_SESSION['pass_update_fail'] = "";
                                          }  
                                        elseif ($_SESSION['landing_error'] === "error") {
                                        echo '<p style="color:red"> An error occurred. Please go back a page and click enter site. </p>';
                                        $_SESSION['landing_error'] = "";
                                          }  
                                        elseif(!isset($_SESSION["loginmsg"])) { 
                                        echo '<p style="color:red"> An error occurred please go back a page, and click enter site. </p>';
                                          }
                                        elseif(isset($_GET['Message'])) {
                                        echo '<p style="color:red"> '.$_GET['Message'].' </p>';   
                                          }  
                                        else { echo "Login to start your session.";
                                          } ?></div>
      <form action="validate_login"  method="post">
        <div class="input-group mb-3">
          <input type="input" class="form-control" placeholder="Username" name="username" id="username" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" placeholder="Password" name="password" id="password" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-8">
          </div>
          <!-- /.col -->
          <div class="col-4">
            <button type="submit" value="login" class="btn btn-primary btn-block">Sign In</button>
          </div>
          <!-- /.col -->
          <a style="padding-left: 15px;" href="pages/forgot-password">Forgot password?</a>
        </div>
      </form>
      <?php echo '<br> '.$_SESSION["loginmsg"].' </br>' ?>
    </div>
    <!-- /.login-card-body -->
  </div>
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="dist/js/adminlte.min.js"></script>
</body>
</html>
