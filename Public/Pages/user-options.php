<?php require_once __DIR__ . '/../../src/handler/configuration.php'; 
      require_once __DIR__ . '/../../src/handler/customer_settings.php';
      require_once __DIR__ . '/../../src/handler/cards.php'; 
      require_once __DIR__ . '/../../src/handler/tracking.php'; ?>

<!DOCTYPE html>

<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Visual Net | User Options</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="../plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="../plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="../plugins/jqvmap/jqvmap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="../dist/css/adminlte.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="../plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="../plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="../plugins/summernote/summernote-bs4.min.css">
  <!-- sweetalert -->
  <link rel="stylesheet" href="../plugins/sweetalert2-theme-bootstrap-4/bootstrap-4.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
  <link rel="stylesheet" href="../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
  <!-- Lightbox2 -->
  <link rel="stylesheet" href="../plugins/lightbox2/src/css/lightbox.css">
  <link rel="stylesheet" href="../plugins/bs-stepper/css/bs-stepper.min.css">
</head>
<body class="hold-transition sidebar-mini layout-fixed layout-navbar-fixed">
<div class="wrapper">


  <?php require_once __DIR__ . '/../../src/handler/sidebar.php'; ?>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="/../dashboard">Home</a></li>
              <li class="breadcrumb-item active">User Options</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row" style="display: flex; align-items: center; justify-content: center;">
           <?php if ($showopen === '1') {
           echo '<a href="/../tables/open-orders">
            <div class="col-lg-3 col-6">
               <div class="small-box bg-info">
                <div class="inner">
                  <h3>'; echo $row_count; echo '</h3>

                  <p>New Orders in Last 30 Days</p>
                </div>
                <div class="icon">
                  <i class="fa fa-chart-pie"></i>
                </div>
                <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
              </div>
              </a>
            </div>'; }
             elseif ($showopen === '0') {
          echo ''; } ?>

             <!-- ./col -->
          <?php if ($enterquote === '1') {
          echo '<a href="/../tables/view-quotes"> 
          <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
              <div class="inner">
                <h3>';echo $row_count2; echo '</h3>

                <p>Quotes done processing in the last 30 days.</p>
              </div>
              <div class="icon">
                <i class="fa fa-truck"></i>
              </div>
              <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
            </div>
            </a>
          </div>'; }
           elseif ($enterquote === '0') {
              echo ''; } ?>

             <!-- ./col -->
           <?php if ($showshipped === '1') {
          echo '<a href="/../tables/shipments">
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-red">
              <div class="inner">
                <h3>'; echo $row_count4; echo '</h3>

                <p>Shipments in the last 30 days</p>
              </div>
              <div class="icon">
                <i class="fa fa-file-invoice-dollar"></i>
              </div>
              <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
            </div>
            </a>
          </div>'; }
          elseif ($showshipped === '0') {
          echo ''; }  ?>

         <?php if ($viewar === '1') {  
          echo '<a href="/../tables/open-invoices">
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-purple">
              <div class="inner">
                <h3>'; echo $row_count3; echo '</h3>

                <p>Open Invoices</p>
              </div>
              <div class="icon">
                <i class="fa fa-dollar-sign"></i>
              </div>
              <div class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></div>
            </div>
            </a>
          </div>'; }
          elseif ($viewar === '0') {
          echo ''; }  ?>

          <!-- ./col -->
        </section>
            
<br>
<section class="content">
 <div class="row d-flex align-items-center justify-content-center">
  <div class="col-md-6">
     <div class="card card-primary">
    <div class="card-header">
     <h3 style="font-size: 25px;" class="card-title"><strong>Change Username</strong></h3>
    </div>
  <div class="card-body p-0">
   <div id="stepper0" class="bs-stepper">
    <div class="bs-stepper-header" role="tablist">
     <div class="step" data-target="#username-part">
      <button type="button" class="step-trigger" role="tab" aria-controls="username-part" id="username-part-trigger">
      <span class="bs-stepper-circle">1</span>
      <span class="bs-stepper-label">Username</span>
     </button>
    </div>
     <div class="line"></div>
      <div class="step" data-target="#new-username-part">
      <button type="button" class="step-trigger" role="tab" aria-controls="new-username-part" id="new-username-part-trigger">
      <span class="bs-stepper-circle">2</span>
      <span class="bs-stepper-label">New Username</span>
     </button>
    </div>
   </div>
   <form action="/../handler/change-username-handler" method="post">
    <div class="bs-stepper-content">
     <div id="username-part" class="content" role="tabpanel" aria-labelledby="username-part-trigger">
      <div class="form-group">
        <p>To change your Username enter your password and click next. Then enter your new Username and click submit.</p>
      <label>Username</label>
      <p><?php echo $_SESSION['username']; ?> </p>
     </div>
     <div class="form-group">
      <label for="exampleInputEmail1">Password</label>
      <input type="password" class="form-control" id="currentpassword" name="currentpassword" placeholder="password" maxlength="10" required>
     </div>
     <button class="btn btn-primary" type="button" onclick="stepper0.next()">Next</button>
    </div>
     <div id="new-username-part" class="content" role="tabpanel" aria-labelledby="new-username-part-trigger">
      <div class="form-group">
      <label for="new-username">New Username</label>
      <input type="text" class="form-control" id="newusername" name="newusername" placeholder="new username" maxlength="40" required>
     </div>
      <button class="btn btn-primary" type="button" onclick="stepper0.previous()">Previous</button>
      <button type="submit" class="btn btn-primary">Submit</button>
      </form>
     </div>
    </div>
   </div>
  </div>
</form>
</div>
   <div class="card card-primary">
    <div class="card-header">
     <h3 style="font-size: 25px;" class="card-title"><strong>Change Email</strong></h3>
    </div>
  <div class="card-body p-0">
   <div id="stepper1" class="bs-stepper">
    <div class="bs-stepper-header" role="tablist">
     <div class="step" data-target="#email-part">
      <button type="button" class="step-trigger" role="tab" aria-controls="email-part" id="email-part-trigger">
      <span class="bs-stepper-circle">1</span>
      <span class="bs-stepper-label">Email</span>
     </button>
    </div>
     <div class="line"></div>
      <div class="step" data-target="#new-email-part">
      <button type="button" class="step-trigger" role="tab" aria-controls="new-email-part" id="new-email-part-trigger">
      <span class="bs-stepper-circle">2</span>
      <span class="bs-stepper-label">New Email</span>
     </button>
    </div>
   </div>
   <form action="/../handler/change-email-handler" method="post">
    <div class="bs-stepper-content">
     <div id="email-part" class="content" role="tabpanel" aria-labelledby="email-part-trigger">
      <div class="form-group">
      <p>To change your Email enter your password and click next. Then enter your new Email and click submit.</p>
      <label>Email</label>
      <p><?php echo $_SESSION['email_address']; ?> </p>
     </div>
     <div class="form-group">
      <label for="exampleInputEmail1">Password</label>
      <input type="password" class="form-control" id="currentpassword" name="currentpassword" placeholder="password" maxlength="10" required>
     </div>
     <button class="btn btn-primary" type="button" onclick="stepper1.next()">Next</button>
    </div>
     <div id="new-email-part" class="content" role="tabpanel" aria-labelledby="new-email-part-trigger">
      <div class="form-group">
      <label for="newemail">New Email</label>
      <input type="text" class="form-control" id="newemail" name="newemail" placeholder="new email" maxlength="50" required>
     </div>
      <button class="btn btn-primary" type="button" onclick="stepper1.previous()">Previous</button>
      <button type="submit" class="btn btn-primary">Submit</button>
      </form>
     </div>
    </div>
   </div>
  </div>
</form>
</div>
<div class="card card-primary">
    <div class="card-header">
     <h3 style="font-size: 25px;" class="card-title"><strong>Change Password</strong></h3>
    </div>
  <div class="card-body p-0">
   <div id="stepper2" class="bs-stepper">
    <div class="bs-stepper-header" role="tablist">
     <div class="step" data-target="#logins-part">
      <button type="button" class="step-trigger" role="tab" aria-controls="logins-part" id="logins-part-trigger">
      <span class="bs-stepper-circle">1</span>
      <span class="bs-stepper-label">Current Password</span>
     </button>
    </div>
     <div class="line"></div>
      <div class="step" data-target="#information-part">
      <button type="button" class="step-trigger" role="tab" aria-controls="information-part" id="information-part-trigger">
      <span class="bs-stepper-circle">2</span>
      <span class="bs-stepper-label">New Password</span>
     </button>
    </div>
   </div>
   <form action="/../handler/change-password-handler" method="post">
    <div class="bs-stepper-content">
     <div id="logins-part" class="content" role="tabpanel" aria-labelledby="logins-part-trigger">
      <div class="form-group">
        <p>To change your password enter your current password and click next. Then enter your new password and confirm it then click submit.</p>
      <label for="exampleInputEmail1">Password</label>
      <input type="password" class="form-control" id="currentpassword" name="currentpassword" placeholder="password" maxlength="10" required>
     </div>
     <button class="btn btn-primary" type="button" onclick="stepper2.next()">Next</button>
    </div>
     <div id="information-part" class="content" role="tabpanel" aria-labelledby="information-part-trigger">
      <div class="form-group">
      <label for="exampleInputEmail1">New Password</label>
      <input type="password" class="form-control" id="newpassword" name="newpassword" placeholder="new password" onkeyup='check();' maxlength="10" required>
     </div>
      <div class="form-group">
      <label for="exampleInputEmail1">Confirm Password</label>
      <input type="password" class="form-control" id="confirmpassword" name="confirmpassword" placeholder="confrim password" onkeyup='check();' maxlength="10" required>
      <span id="message"></span>
     </div>
      <button class="btn btn-primary" type="button" onclick="stepper2.previous()">Previous</button>
      <button type="submit" class="btn btn-primary">Submit</button>
      </form>
     </div>
    </div>
   </div>
  </div>
 </div>
</div>
</div>
</section>
<!-- /.content -->
</div>
</div>
          
<?php require_once __DIR__ . '/../../src/handler/footer.php'; ?>

<!-- jQuery -->
<script src="../plugins/jquery/jquery.min.js"></script>
<!-- jQuery UI 1.11.4 -->
<script src="../plugins/jquery-ui/jquery-ui.min.js"></script>
<!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<!-- Bootstrap 4 -->
<script src="../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- ChartJS -->
<script src="../plugins/chart.js/Chart.min.js"></script>
<!-- Sparkline -->
<script src="../plugins/sparklines/sparkline.js"></script>
<!-- JQVMap -->
<script src="../plugins/jqvmap/jquery.vmap.min.js"></script>
<script src="../plugins/jqvmap/maps/jquery.vmap.usa.js"></script>
<!-- jQuery Knob Chart -->
<script src="../plugins/jquery-knob/jquery.knob.min.js"></script>
<!-- daterangepicker -->
<script src="../plugins/moment/moment.min.js"></script>
<script src="../plugins/daterangepicker/daterangepicker.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="../plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Summernote -->
<script src="../plugins/summernote/summernote-bs4.min.js"></script>
<!-- overlayScrollbars -->
<script src="../plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="../dist/js/adminlte.js"></script>
<script src="../plugins/jszip/jszip.min.js"></script>
<script src="../plugins/pdfmake/pdfmake.min.js"></script>
<script src="../plugins/pdfmake/vfs_fonts.js"></script>
<!-- Lightbox2 -->
<script src="../plugins/lightbox2/src/js/lightbox.js"></script>
<script src="../plugins/sweetalert2/sweetalert2.min.js"></script>
<script src="../plugins/toastr/toastr.min.js"></script>
<script src="../plugins/bs-stepper/js/bs-stepper.min.js"></script>
<script>
$('#form3').submit(function() {
    var pass = true;
    //some validations

    if(pass == false){
        return false;
    }
    $("#PleaseWait").show();

    return true;
});
</script>
<script>
  $(document).keypress(
  function(event){
    if (event.which == '13') {
      event.preventDefault();
    }
});
</script>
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
<script>
document.addEventListener('DOMContentLoaded', function () {
    window.stepper0 = new Stepper(document.getElementById('stepper0'))
  })
</script>    
<script>
document.addEventListener('DOMContentLoaded', function () {
    window.stepper1 = new Stepper(document.getElementById('stepper1'))
  })
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    window.stepper2 = new Stepper(document.getElementById('stepper2'))
  })
</script>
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
        title: "Your password has been updated."
      })
    });
    </script>';
     $_SESSION['success'] ="";
      }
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
        title: "Please fill out all required fields."
      })
    });
    </script>';
     $_SESSION['form_error'] ="";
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
        title: "New Password and Confirm Password must be the same."
      })
    });
    </script>';
     $_SESSION['pass_match_error'] ="";
      }
    if($_SESSION['pass_current_error'] === "error") {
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
        title: "Current Password is incorrect."
      })
    });
    </script>';
     $_SESSION['pass_current_error'] ="";
      }
    if($_SESSION['pass_current_error2'] === "error") {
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
        title: "Password is incorrect."
      })
    });
    </script>';
     $_SESSION['pass_current_error2'] ="";
      }  
    if($_SESSION['success_username'] === "success") {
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
        title: "Your username has been updated."
      })
    });
    </script>';
     $_SESSION['success_username'] ="";
      }
    if($_SESSION['username_len_error'] === "error") {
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
        title: "Username can only be up to 40 characters long."
      })
    });
    </script>';
     $_SESSION['username_len_error'] ="";
      }
    if($_SESSION['password_len_error'] === "error") {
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
     $_SESSION['password_len_error'] ="";
      }
    if($_SESSION['success_email'] === "success") {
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
        title: "Your Email has been updated"
      })
    });
    </script>';
     $_SESSION['success_email'] ="";
      }
    if($_SESSION['email_len_error'] === "error") {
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
        title: "Email can only be up to 50 characters long."
      })
    });
    </script>';
     $_SESSION['email_len_error'] ="";
     } ?>   
</body>
</html>
